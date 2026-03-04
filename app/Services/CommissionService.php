<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\CommissionSlab;
use App\Models\CommissionLedger;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommissionService
{
    /**
     * Distribute commissions based on a successful transaction.
     */
    public function distribute(Transaction $transaction)
    {
        // 1. Find the applicable slab
        $slab = CommissionSlab::where('service_name', 'LIKE', '%' . $transaction->service_type . '%')
            ->where('min_range', '<=', $transaction->amount)
            ->where('max_range', '>=', $transaction->amount)
            ->where('status', true)
            ->first();

        if (!$slab) {
            Log::warning('No commission slab found for transaction', ['txid' => $transaction->txid, 'service' => $transaction->service_type, 'amount' => $transaction->amount]);
            return;
        }

        DB::transaction(function () use ($transaction, $slab) {
            $retailer = $transaction->user;
            $distributor = $retailer->distributor; // Relationship from parent_id

            // Calculate amounts
            $retailerComm = $this->calculateAmount($transaction->amount, $slab->retailer_comm, $slab->comm_type);
            $distributorComm = $this->calculateAmount($transaction->amount, $slab->distributor_comm, $slab->comm_type);

            // Double commission protection check (already processed?)
            $exists = CommissionLedger::where('transaction_id', $transaction->id)->exists();
            if ($exists) {
                Log::error('Double commission distribution attempt blocked', ['txid' => $transaction->txid]);
                return;
            }

            // 2. Credit Retailer (if applicable - usually included in after_balance for AEPS but let's be explicit if needed)
            // Note: For AEPS, the retailer usually gets the amount + commission.
            // If the transaction logic already handled retailer balance, we just log it.
            // Otherwise, we credit.
            
            // 3. Credit Distributor
            if ($distributor) {
                $distWallet = $distributor->wallet;
                $before = $distWallet->balance;
                $distWallet->increment('balance', $distributorComm);
                $distWallet->increment('commission_balance', $distributorComm);

                // Log in Ledger
                CommissionLedger::create([
                    'transaction_id' => $transaction->id,
                    'user_id' => $distributor->id,
                    'user_role' => 'distributor',
                    'amount' => $distributorComm,
                    'service_type' => $transaction->service_type,
                    'description' => "Commission for Retailer {$retailer->name} - TXID: {$transaction->txid}"
                ]);

                // Create a separate transaction entry for the distributor's wallet history
                Transaction::create([
                    'txid' => 'COMM-' . strtoupper(substr(uniqid(), -8)),
                    'user_id' => $distributor->id,
                    'amount' => $distributorComm,
                    'before_balance' => $before,
                    'after_balance' => $distWallet->fresh()->balance,
                    'type' => 'credit',
                    'service_type' => 'COMMISSION',
                    'status' => 'success',
                    'description' => "Commission earned from {$retailer->name} on AEPS/DMT"
                ]);
            }

            // Log Retailer Commission (even if already credited in main txn)
            CommissionLedger::create([
                'transaction_id' => $transaction->id,
                'user_id' => $retailer->id,
                'user_role' => 'retailer',
                'amount' => $retailerComm,
                'service_type' => $transaction->service_type,
                'description' => "Self Commission - TXID: {$transaction->txid}"
            ]);
        });
    }

    private function calculateAmount($base, $rate, $type)
    {
        if ($type === 'percentage') {
            return ($base * $rate) / 100;
        }
        return $rate; // flat
    }
}
