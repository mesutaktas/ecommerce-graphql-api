<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Commands\LoginUserCommand;
use App\Domain\Auth\Services\AuthService;
use App\Domain\Auth\Entities\User;

class LoginUserUseCase
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function execute(LoginUserCommand $command): User
    {
        return $this->authService->authenticate(
            $command->email,
            $command->password
        );
    }
}