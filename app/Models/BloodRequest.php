<?php

namespace App\Models;

use App\Enums\BloodType;
use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable(['blood_bank_id', 'created_by', 'blood_type', 'units_required', 'priority', 'needed_by', 'status', 'notes', 'closing_note'])]
class BloodRequest extends Model
{
    protected function casts(): array
    {
        return [
            'blood_type' => BloodType::class,
            'priority' => RequestPriority::class,
            'status' => RequestStatus::class,
            'units_required' => 'integer',
            'needed_by' => 'datetime',
        ];
    }

    public function bloodBank(): BelongsTo
    {
        return $this->belongsTo(BloodBank::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function donations(): HasManyThrough
    {
        return $this->hasManyThrough(Donation::class, Booking::class);
    }

    //"expired" is computed from needed_by and never stored.
    public function displayStatus(): string
    {
        if ($this->status === RequestStatus::Open && $this->needed_by->isPast()) {
            return 'expired';
        }

        return $this->status->value;
    }

    public function scopeOpen(Builder $query): void
    {
        $query->where('status', RequestStatus::Open)->where('needed_by', '>', now());
    }

    public function scopeExpired(Builder $query): void
    {
        $query->where('status', RequestStatus::Open)->where('needed_by', '<=', now());
    }
}
