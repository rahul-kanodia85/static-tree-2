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
        Schema::create('newborns', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Member::class);
            $table->string('name');
            $table->date('birthdate');
            $table->string('father_name');
            $table->string('mother_name');
            $table->boolean('status')->default(Status::PENDING);
            $table->foreignIdFor(Branch::class)
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('host_branch_id')
                ->nullable()
                ->constrained('branches','id')
                ->cascadeOnDelete();
            $table->tinyInteger("gender")->nullable();
            $table->tinyInteger("relation")->nullable();
            $table->string("contact_phone")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newborns');
    }
};
