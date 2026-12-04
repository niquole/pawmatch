<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\ProviderProfile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(['adopter', 'provider'])],
            'provider_type' => [
                'nullable',
                Rule::requiredIf(fn () => ($input['role'] ?? null) === 'provider'),
                Rule::in(['individual', 'foster', 'shelter', 'organization']),
            ],
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
            'role' => $input['role'],
        ]);

        if ($user->role === 'provider') {
            ProviderProfile::create([
                'user_id' => $user->id,
                'provider_type' => $input['provider_type'],
            ]);
        }

        return $user;
    }
}
