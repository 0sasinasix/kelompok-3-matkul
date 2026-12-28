<?php

namespace App\Services\Sso;

use App\Contracts\SsoIdentityProvider;
use App\Data\SsoIdentity;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MockSsoIdentityProvider implements SsoIdentityProvider
{
    public function authenticate(string $identifier, string $password): ?SsoIdentity
    {
        $user = User::query()
            ->where('email', mb_strtolower(trim($identifier)))
            ->where('is_active', true)
            ->first();

        if (! $user || ! $user->sso_subject || ! Hash::check($password, $user->password)) {
            return null;
        }

        return new SsoIdentity(
            subject: $user->sso_subject,
            name: $user->name,
            email: $user->email,
            role: $user->role,
        );
    }
}
