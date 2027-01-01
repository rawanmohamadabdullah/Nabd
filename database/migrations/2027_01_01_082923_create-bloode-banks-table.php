<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained();
            $table->string('name');
            $table->string('address');
            $table->string('phone');
            $table->time('opens_at');
            $table->time('closes_at');
            $table->unsignedInteger('donors_per_slot');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_banks');
    }
};
