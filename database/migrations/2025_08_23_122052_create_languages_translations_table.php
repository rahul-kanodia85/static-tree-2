<?php

use App\Models\Language;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('languages_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Language::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('translation_id')
                ->constrained('languages', 'id')
                ->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('languages_translations');
    }
};
