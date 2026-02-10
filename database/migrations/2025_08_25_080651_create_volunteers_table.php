<?php

use App\Models\VolunteerJob;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(VolunteerJob::class)->constrained()->cascadeOnDelete();
            $table->tinyText('name');
            $table->string('email');
            $table->tinyText('address');
            $table->string('phone');
            $table->longText('service_description');
            $table->boolean('viewed')->default(0);
            $table->boolean('mail_sent')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteers');
    }
};
