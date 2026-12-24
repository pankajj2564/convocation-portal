<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'gateway_reference_id')) {
                $table->string('gateway_reference_id')->nullable()->after('status')->index();
            }
            if (!Schema::hasColumn('payments', 'bank_ref_num')) {
                $table->string('bank_ref_num')->nullable()->after('gateway_reference_id')->index();
            }
            if (!Schema::hasColumn('payments', 'gateway_response')) {
                $table->json('gateway_response')->nullable()->after('bank_ref_num');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'gateway_reference_id',
                'bank_ref_num',
                'gateway_response',
            ]);
        });
    }
};