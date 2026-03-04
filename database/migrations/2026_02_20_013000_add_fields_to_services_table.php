<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'retailer_charge')) {
                $table->decimal('retailer_charge', 10, 2)->default(0)->after('is_enabled');
            }
            if (!Schema::hasColumn('services', 'distributor_charge')) {
                $table->decimal('distributor_charge', 10, 2)->default(0)->after('retailer_charge');
            }
            if (!Schema::hasColumn('services', 'icon')) {
                $table->string('icon')->nullable()->after('distributor_charge');
            }
            if (!Schema::hasColumn('services', 'description')) {
                $table->text('description')->nullable()->after('icon');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['retailer_charge', 'distributor_charge', 'icon', 'description']);
        });
    }
};
