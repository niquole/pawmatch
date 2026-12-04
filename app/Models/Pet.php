<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'provider_id',
        'name',
        'species',
        'breed',
        'gender',
        'birth_date',
        'size',
        'description',
        'personality',
        'is_vaccinated',
        'is_neutered',
        'medical_information',
        'special_needs',
        'city',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'personality' => 'array',
            'is_vaccinated' => 'boolean',
            'is_neutered' => 'boolean',
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(PetPhoto::class);
    }
}