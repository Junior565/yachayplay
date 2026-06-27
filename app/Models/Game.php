<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'title',
        'type',
        'location',
        'description',
        'difficulty',
        'icon'
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class);
    }

    public function getTypeTranslatedAttribute(): string
    {
        return match($this->type) {
            'mathematics' => 'matemáticas',
            'literacy' => 'literacidad',
            'memory' => 'memoria',
            'word_match' => 'palabras',
            default => $this->type
        };
    }
}
