<?php

use App\Enums\BloodType;
use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_bank_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->enum('blood_type', array_column(BloodType::cases(), 'value'));
            $table->unsignedInteger('units_required');
            $table->enum('priority', array_column(RequestPriority::cases(), 'value'))->default(RequestPriority::Normal->value);
            $table->dateTime('needed_by');
            $table->enum('status', array_column(RequestStatus::cases(), 'value'))->default(RequestStatus::Open->value);
            $table->text('notes')->nullable();
            $table->text('closing_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
