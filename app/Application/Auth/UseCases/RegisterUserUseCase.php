<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Commands\RegisterUserCommand;
use App\Domain\Auth\Services\AuthService;
use App\Domain\Auth\Entities\User;

class RegisterUserUseCase
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function execute(RegisterUserCommand $command): User
    {
        return $this->authService->register(
            $command->name,
            $command->email,
            $command->password
        );
    }
}