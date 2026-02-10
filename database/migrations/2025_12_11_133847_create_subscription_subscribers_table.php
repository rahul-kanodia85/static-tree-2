<?php

use App\Models\Branch;
use App\Models\City;
use App\Models\Donation;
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
        Schema::create('subscription_subscribers', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Donation::class)->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone');
            $table->foreignIdFor(City::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Branch::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_subscribers');
    }
};
