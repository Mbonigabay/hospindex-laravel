<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HospitalResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'city' => $this->city,
            'district' => $this->district,
            'is_active' => (bool) $this->is_active,
            'insurances' => InsuranceResource::collection($this->whenLoaded('insurances')),
            'doctors_count' => $this->whenCounted('doctors'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
