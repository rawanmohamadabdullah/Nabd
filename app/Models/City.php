<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class City extends Model
{
    public function bloodBanks(): HasMany
    {
        return $this->hasMany(BloodBank::class);
    }

    public function donorProfiles(): HasMany
    {
        return $this->hasMany(DonorProfile::class);
    }
}
