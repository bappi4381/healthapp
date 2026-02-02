<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('status')->default('pending')->change(); // Change from enum to string for more flexibility
            $table->enum('appointment_type', ['AI', 'Direct', 'Follow-up'])->default('Direct')->after('status');
            $table->text('cancellation_reason')->nullable()->after('appointment_type');
            $table->foreignId('rescheduled_from_id')->nullable()->after('cancellation_reason')->constrained('appointments')->onDelete('set null');
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->integer('max_daily_appointments')->default(50)->after('consultation_fee');
            $table->boolean('is_suspended')->default(false)->after('max_daily_appointments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['appointment_type', 'cancellation_reason', 'rescheduled_from_id']);
            // Reverting string to enum is tricky in some DBs, keeping it string is safer for down too if we don't care about strictness.
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['max_daily_appointments', 'is_suspended']);
        });
    }
};
