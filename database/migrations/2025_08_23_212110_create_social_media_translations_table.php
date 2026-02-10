<?php

use App\Models\SocialMedia;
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
        Schema::create('social_media_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(SocialMedia::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('translation_id')
                ->constrained('languages', 'id')
                ->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media_translations');
    }
};
