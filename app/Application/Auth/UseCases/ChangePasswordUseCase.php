<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Commands\ChangePasswordCommand;
use App\Domain\Auth\Services\AuthService;
use App\Domain\Auth\Entities\User;

class ChangePasswordUseCase
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function execute(ChangePasswordCommand $command): User
    {
        return $this->authService->changePassword(
            $command->userId,
            $command->currentPassword,
            $command->newPassword
        );
    }
}