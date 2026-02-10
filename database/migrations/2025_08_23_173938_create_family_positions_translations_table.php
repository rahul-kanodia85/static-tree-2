<?php

use App\Models\FamilyPosition;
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
        Schema::create('family_positions_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(FamilyPosition::class)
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
     */
    public function down(): void
    {
        Schema::dropIfExists('family_positions_translations');
    }
};
