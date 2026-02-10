<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First drop the family_infos table if it exists
        Schema::dropIfExists('family_infos');

        // Then check if the people table exists and has the family_info_id column
        if (Schema::hasTable('people') && Schema::hasColumn('people', 'family_info_id')) {
            // Use DB::statement to directly modify the table structure
            // This bypasses Laravel's schema builder and directly executes SQL
            DB::statement('ALTER TABLE people DROP COLUMN family_info_id');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration cannot be reversed automatically.
        // To reverse it, you would need to recreate the family_infos table
        // and add the foreign key back to the people table.
    }
};
