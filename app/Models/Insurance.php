<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Insurance extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'is_active'];

    public function hospitals(): BelongsToMany
    {
        return $this->belongsToMany(Hospital::class);
    }
}
