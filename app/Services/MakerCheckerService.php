<?php

namespace App\Services;

use App\Models\MakerCheckerRequest;
use Illuminate\Support\Facades\Auth;

class MakerCheckerService
{
    /**
     * Create a pending request for a sensitive action.
     */
    public static function createRequest($entityType, $entityId, $actionType, array $payload, $comment = null)
    {
        return MakerCheckerRequest::create([
            'requestor_id' => Auth::id(),
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'action_type' => $actionType,
            'payload' => $payload,
            'status' => 'pending',
            'admin_comment' => $comment,
        ]);
    }

    /**
     * Approve a pending request and apply the changes.
     */
    public static function approve($requestId)
    {
        $request = MakerCheckerRequest::findOrFail($requestId);
        
        if ($request->requestor_id === Auth::id() && !config('app.debug')) {
            throw new \Exception('Maker cannot be the Checker. Another admin must approve.');
        }

        $entityClass = "App\\Models\\" . $request->entity_type;
        $entity = $entityClass::findOrFail($request->entity_id);

        // Apply payload
        $entity->update($request->payload);

        // Record Approval in Audit Log
        if (method_exists($entity, 'logAudit')) {
            $entity->logAudit('Action Approved', 'Checker approved ' . $request->action_type, [
                'request_id' => $request->id,
                'maker_id' => $request->requestor_id,
                'checker_id' => Auth::id(),
                'applied_payload' => $request->payload
            ]);
        }

        $request->update([
            'approver_id' => Auth::id(),
            'status' => 'approved',
            'processed_at' => now(),
        ]);

        return $entity;
    }

    /**
     * Reject a pending request.
     */
    public static function reject($requestId, $reason)
    {
        $request = MakerCheckerRequest::findOrFail($requestId);
        
        // Record Rejection in Audit Log
        $entityClass = "App\\Models\\" . $request->entity_type;
        $entity = $entityClass::find($request->entity_id);
        if ($entity && method_exists($entity, 'logAudit')) {
            $entity->logAudit('Action Rejected', 'Checker rejected ' . $request->action_type . ': ' . $reason, [
                'request_id' => $request->id,
                'maker_id' => $request->requestor_id,
                'checker_id' => Auth::id(),
                'reason' => $reason
            ]);
        }

        $request->update([
            'approver_id' => Auth::id(),
            'status' => 'rejected',
            'admin_comment' => $reason,
            'processed_at' => now(),
        ]);

        return $request;
    }
}
