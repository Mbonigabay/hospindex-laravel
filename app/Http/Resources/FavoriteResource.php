<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FavoriteResource extends JsonResource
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
            'favoritable_type' => $this->favoritable_type,
            'favoritable_id' => $this->favoritable_id,
            'favoritable' => $this->whenLoaded('favoritable', function() {
                if ($this->favoritable_type === 'App\Models\Doctor') {
                    return new DoctorResource($this->favoritable);
                }
                return new HospitalResource($this->favoritable);
            }),
            'created_at' => $this->created_at,
        ];
    }
}
