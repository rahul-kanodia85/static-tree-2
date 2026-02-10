<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->boolean('enable_notifications')->after('is_notables')->default(true);
            $table->boolean('enable_newborn_notification')->after('enable_notifications')->default(true);
            $table->boolean('enable_death_case_notification')->after('enable_newborn_notification')->default(true);
            $table->boolean('enable_marriage_notification')->after('enable_death_case_notification')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['enable_notifications', 'enable_newborn_notification', 'enable_death_case_notification', 'enable_marriage_notification']);
        });
    }
};
