<?php

namespace App\Domain\Auth\Contracts;

use App\Domain\Auth\Entities\User;
use App\Domain\Auth\ValueObjects\Email;

interface UserRepositoryInterface
{
    public function findById(string $id): ?User;
    
    public function findByEmail(Email $email): ?User;
    
    public function save(User $user): void;
    
    public function delete(string $id): void;
    
    public function emailExists(Email $email): bool;
}