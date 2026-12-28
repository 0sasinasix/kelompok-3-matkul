<?php

namespace App\Contracts;

use App\Data\SsoIdentity;

interface SsoIdentityProvider
{
    public function authenticate(string $identifier, string $password): ?SsoIdentity;
}
