<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'name',
        'grade',
        'community',
        'avatar',
        'preferred_language'
    ];

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    public function getTotalScoreAttribute(): int
    {
        return $this->progress()->sum('score');
    }
}
