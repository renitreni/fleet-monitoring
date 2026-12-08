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
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('premium_trial_ends_at')->nullable()->after('plan');
            $table->string('phone')->nullable()->after('premium_trial_ends_at');
            $table->boolean('sms_reminders')->default(false)->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['premium_trial_ends_at', 'phone', 'sms_reminders']);
        });
    }
};
