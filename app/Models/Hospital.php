<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hospital extends Model
{
    use SoftDeletes, Searchable, HasFactory;

    protected $fillable = [
        'name',
        'description',
        'city',
        'district',
        'is_active',
    ];

    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'city' => $this->city,
            'district' => $this->district,
            'insurances' => $this->insurances->pluck('name')->toArray(),
            'doctors' => $this->doctors->map(fn($doctor) => $doctor->first_name . ' ' . $doctor->last_name)->toArray(),
        ];
    }


    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(Doctor::class);
    }

    public function insurances(): BelongsToMany
    {
        return $this->belongsToMany(Insurance::class);
    }

    public function favorites(): MorphMany
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }
}
