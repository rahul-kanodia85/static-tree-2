<?php

use App\Enums\Status;
use App\Models\Branch;
use App\Models\Member;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('death_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Member::class)
                ->constrained()
                ->cascadeOnUpdate();
            $table->foreignIdFor(Branch::class)
                ->nullable()
                ->constrained()
                ->cascadeOnUpdate();
            $table->string('name');
            $table->date('death_date');
            $table->string('relation');
            $table->tinyInteger('status')->default(Status::PENDING);
            $table->string('burial_location_longitude')->nullable();
            $table->string('burial_location_latitude')->nullable();
            $table->string('burial_location')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('death_cases');
    }
};
