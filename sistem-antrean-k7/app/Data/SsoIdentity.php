<?php

namespace App\Data;

final readonly class SsoIdentity
{
    public function __construct(
        public string $subject,
        public string $name,
        public string $email,
        public string $role,
    ) {}
}
