<?php

use App\Enums\MaritalStatus;
use App\Enums\Status;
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
        Schema::create('wives', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Member::class)->constrained()->cascadeOnDelete();
            $table->foreignId('wife_member_id')
                ->nullable()
                ->constrained('members', 'id')
                ->cascadeOnDelete();
            $table->string("full_name")->nullable();
            $table->string("family_name")->nullable();
            $table->tinyInteger("status")->default(Status::PENDING);
            $table->tinyInteger("marital_status")->default(MaritalStatus::SINGLE);
            $table->date("marriage_date")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wives');
    }
};
