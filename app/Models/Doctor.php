<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use SoftDeletes, Searchable, HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'bio',
        'city',
        'district',
        'is_active',
    ];

    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'bio' => $this->bio,
            'city' => $this->city,
            'district' => $this->district,
            'specialties' => $this->specialties->pluck('name')->toArray(),
            'hospitals' => $this->hospitals->pluck('name')->toArray(),
        ];
    }


    public function hospitals(): BelongsToMany
    {
        return $this->belongsToMany(Hospital::class);
    }

    public function specialties(): BelongsToMany
    {
        return $this->belongsToMany(Specialty::class);
    }

    public function favorites(): MorphMany
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }
}
