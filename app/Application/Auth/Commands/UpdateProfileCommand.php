<?php

namespace App\Application\Auth\Commands;

class UpdateProfileCommand
{
    public function __construct(
        public readonly string $userId,
        public readonly ?string $name = null,
        public readonly ?string $email = null
    ) {}
}