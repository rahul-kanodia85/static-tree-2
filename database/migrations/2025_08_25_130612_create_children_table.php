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
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Member::class)->constrained()->cascadeOnDelete();
            $table->tinyInteger("gender");
            $table->string("name");
            $table->tinyInteger("marital_status")->default(MaritalStatus::SINGLE);
            $table->date("birth_date")->nullable();
            $table->tinyInteger("status")->default(Status::PENDING);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
