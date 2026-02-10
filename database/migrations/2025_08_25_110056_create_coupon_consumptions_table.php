<?php

use App\Models\Coupon;
use App\Models\Member;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coupon_consumptions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Member::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(Coupon::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupon_consumptions');
    }
};
