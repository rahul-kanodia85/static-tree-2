<?php

use App\Enums\MemberStatuses;
use App\Models\Branch;
use App\Models\City;
use App\Models\FamilyPosition;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->foreignIdFor(Branch::class)->constrained();
            $table->foreignIdFor(City::class)->constrained();
            $table->string('email')->nullable();
            $table->string('country_code')->nullable();
            $table->string('password');
            $table->boolean('status')->default(MemberStatuses::PENDING);
            $table->date('birth_date')->nullable();
            $table->boolean('gender')->comment('0 => Male,1 => Female');
            $table->boolean('hide_phone')->default(false);
            $table->foreignIdFor(FamilyPosition::class)
                ->nullable()
                ->constrained();
            // Extra Information
            $table->text('about')->nullable();
            $table->string('avatar')->nullable();
            $table->string('ID_number')->nullable();
            $table->string('job')->nullable();
            $table->string('mother_name')->nullable();
            $table->tinyText('linked_in_profile')->nullable();
            $table->boolean('verified_to_reset_password')->default(false);
            $table->boolean('is_notables')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
