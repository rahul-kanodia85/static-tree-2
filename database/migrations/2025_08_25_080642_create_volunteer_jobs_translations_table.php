<?php

use App\Models\VolunteerJob;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('volunteer_jobs_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(VolunteerJob::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('translation_id')
                ->constrained('languages', 'id')
                ->cascadeOnDelete();
            $table->string("title")->nullable();
            $table->string("description")->nullable();
            $table->string("address")->nullable();
            $table->json("steps")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_jobs_translations');
    }
};
