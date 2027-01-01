<?php

namespace App\Models;

use App\Enums\BloodType;
use App\Enums\Gender;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'city_id', 'blood_type', 'birth_date', 'gender', 'weight', 'last_donation_date'])]
class DonorProfile extends Model
{
    protected function casts(): array
    {
        return [
            'blood_type' => BloodType::class,
            'gender' => Gender::class,
            'birth_date' => 'date',
            'weight' => 'decimal:2',
            'last_donation_date' => 'date',
            'banned_until' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
