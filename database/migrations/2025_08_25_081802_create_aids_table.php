<?php

use App\Enums\Status;
use App\Models\Category;
use App\Models\City;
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
        Schema::create('aids', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Member::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(City::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Category::class)->constrained()->cascadeOnDelete();

            $table->string("name");
            $table->string("phone");
            $table->json("uploaded_attachments")->nullable();
            $table->string("national_id");
            $table->string("age");
            $table->tinyInteger("house_status")->default(1)->comment("1=> own,2=>rent");
            $table->string("rent_value")->nullable();
            $table->tinyInteger("social_status")->default(1)->comment("1=>married,2=>singel");
            $table->tinyInteger("num_boys")->default(0);
            $table->tinyInteger("num_girls")->default(0);
            $table->boolean("is_employee")->default(false);
            $table->boolean("is_father_live")->default(false);
            $table->boolean("is_mother_live")->default(false);
            $table->boolean("has_insurance")->default(false);
            $table->string("insurance_value")->nullable();
            $table->boolean("has_citizen_account")->default(false);
            $table->string("citizen_account_value")->nullable();
            $table->text("reason");
            $table->tinyInteger("status")->default(Status::PENDING);
            $table->dateTime("deleted_by_user_at")->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aids');
    }
};
