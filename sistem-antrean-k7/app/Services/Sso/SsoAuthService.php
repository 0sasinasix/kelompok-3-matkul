<?php

namespace App\Services\Sso;

use App\Contracts\SsoIdentityProvider;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SsoAuthService
{
    public function __construct(
        private readonly SsoIdentityProvider $identityProvider,
    ) {}

    public function login(string $identifier, string $password): ?User
    {
        $identity = $this->identityProvider->authenticate($identifier, $password);

        if (! $identity) {
            return null;
        }

        $user = User::query()
            ->where('sso_subject', $identity->subject)
            ->where('role', $identity->role)
            ->where('is_active', true)
            ->first();

        if (! $user) {
            return null;
        }

        Auth::login($user);

        return $user;
    }

    public function logout(): void
    {
        Auth::logout();
    }
}
