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
        Schema::table('branches', function (Blueprint $table) {
            $table->unsignedBigInteger('ancestor_id')
                ->nullable()
                ->after('id');
            $table->string('head_path')
                ->nullable()
                ->after('ancestor_id');

            $table->foreign('ancestor_id')
                ->references('id')
                ->on('family_trees')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn(['ancestor_id', 'head_path']);
        });
    }
};
