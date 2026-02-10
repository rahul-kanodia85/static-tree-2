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
        Schema::table('settings', function (Blueprint $table) {
            $table->enum('type', ['text', 'checkbox', 'radio', 'textarea', 'file', 'select', 'summernote', 'repeater', 'date'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->enum('type', ['text', 'checkbox', 'radio', 'textarea', 'file', 'select', 'summernote', 'repeater'])->change();
        });
    }
};
