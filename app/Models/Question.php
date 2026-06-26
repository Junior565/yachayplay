<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'game_id',
        'question_es',
        'question_qu',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'explanation_es',
        'explanation_qu',
        'image',
        'points'
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class);
    }
}
