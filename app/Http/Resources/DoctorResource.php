<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->first_name . ' ' . $this->last_name,
            'bio' => $this->bio,
            'city' => $this->city,
            'district' => $this->district,
            'is_active' => (bool) $this->is_active,
            'specialties' => SpecialtyResource::collection($this->whenLoaded('specialties')),
            'hospitals' => HospitalResource::collection($this->whenLoaded('hospitals')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
