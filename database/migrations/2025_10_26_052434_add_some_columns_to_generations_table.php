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
        Schema::table('generations', function (Blueprint $table) {
            $table->integer('level')->after('id')->nullable();
            $table->string('leaf_template')->after('level')->nullable();
            $table->integer('start_year')->after('leaf_template')->nullable();
            $table->integer('end_year')->after('start_year')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('generations', function (Blueprint $table) {
            $table->dropColumn(['level', 'leaf_template', 'start_year', 'end_year']);
        });
    }
};
