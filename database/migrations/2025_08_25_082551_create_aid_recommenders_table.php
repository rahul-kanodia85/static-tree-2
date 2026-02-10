<?php

use App\Models\Aid;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aid_recommenders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Aid::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->string("name");
            $table->string("phone");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aid_recommenders');
    }
};
