<?php

use App\Enums\Status;
use App\Models\Child;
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
        Schema::create('child_husbands', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Member::class)->constrained()->cascadeOnDelete();
            $table->foreignId("husband_member_id")
                ->nullable()
                ->constrained('members', 'id')
                ->cascadeOnDelete();
            $table->string("name");
            $table->foreignIdFor(Child::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->tinyInteger("status")->default(Status::PENDING);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('child_husbands');
    }
};
