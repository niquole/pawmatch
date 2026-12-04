<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdopterProfile extends Model
{
    protected $fillable = [
        'user_id',
        'city',
        'bio',
        'birth_date',
        'lifestyle',
        'pet_preferences',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'lifestyle' => 'array',
            'pet_preferences' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}