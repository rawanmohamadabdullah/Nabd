<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Health data: expose it only to its owner or to the bank the donor booked with.
 *
 * @mixin \App\Models\DonorProfile
 */
class DonorProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'blood_type' => $this->blood_type->value,
            'birth_date' => $this->birth_date->toDateString(),
            'gender' => $this->gender->value,
            'weight' => (float) $this->weight,
            'last_donation_date' => $this->last_donation_date?->toDateString(),
            'city' => $this->whenLoaded('city', fn (): array => [
                'id' => $this->city->id,
                'name' => $this->city->name,
            ]),
        ];
    }
}
