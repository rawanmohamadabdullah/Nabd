<?php

use App\Enums\BloodType;
use App\Enums\Gender;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->constrained();
            $table->enum('blood_type', array_column(BloodType::cases(), 'value'));
            $table->date('birth_date');
            $table->enum('gender', array_column(Gender::cases(), 'value'));
            $table->decimal('weight', 5, 2);
            $table->date('last_donation_date')->nullable();
            $table->date('banned_until')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donor_profiles');
    }
};
