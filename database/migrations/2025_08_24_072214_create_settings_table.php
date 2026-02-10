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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('section');
            $table->string('col')->default(6);
            $table->enum('type', ['text', 'checkbox', 'radio', 'textarea', 'file', 'select', 'summernote', 'repeater']);
            $table->string("predefined_values")->nullable();
            $table->tinyInteger("has_localization")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
