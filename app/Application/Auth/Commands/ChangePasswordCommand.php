<?php

namespace App\Application\Auth\Commands;

class ChangePasswordCommand
{
    public function __construct(
        public readonly string $userId,
        public readonly string $currentPassword,
        public readonly string $newPassword
    ) {}
}