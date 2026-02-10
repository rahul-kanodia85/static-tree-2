<?php

use App\Models\Branch;
use App\Models\FamilyTree;
use App\Models\Generation;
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
        Schema::create('family_trees', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Member::class)
                ->nullable()
                ->constrained()
                ->onDelete('set null');
            $table->foreignIdFor(Generation::class)->constrained();
            $table->foreignIdFor(Branch::class)->constrained();
            $table->foreignIdFor(FamilyTree::class, 'parent_id')
                ->nullable()
                ->constrained('family_trees', 'id');
            $table->string('name');
            $table->string('nickname')->nullable();
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->tinyInteger('status')->default(2);
            $table->tinyInteger('marital_status')->comment('1=>married,2=>divorced,3=>widow,4=>dead,5=>singel');
            $table->bigInteger('order')->nullable();
            $table->string('path')->nullable();
            $table->integer('birth_year')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('family_code')->nullable();
            $table->string('image')->nullable();
            $table->tinyInteger('gender')->default(1)->comment('1=>male,2=>female');
            $table->boolean('is_live')->nullable();
            $table->date('birth_date')->nullable();
            $table->date('death_date')->nullable();
            $table->longText('notes')->nullable();
            $table->string('position')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_trees');
    }
};
