<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Commands\UpdateProfileCommand;
use App\Domain\Auth\Services\AuthService;
use App\Domain\Auth\Entities\User;

class UpdateProfileUseCase
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function execute(UpdateProfileCommand $command): User
    {
        return $this->authService->updateProfile(
            $command->userId,
            $command->name,
            $command->email
        );
    }
}