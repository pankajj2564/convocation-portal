<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Default 0.00 rakha hai taaki jin students ka overdue nahi hai unme null na aaye
            $table->decimal('overdue', 10, 2)->default(0.00)->after('passing_year');
            $table->string('payment_status', 20)->default('pending')->after('overdue');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('overdue');
            $table->dropColumn('payment_status');
        });
    }
};