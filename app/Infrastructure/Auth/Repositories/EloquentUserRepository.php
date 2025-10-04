<?php

namespace App\Infrastructure\Auth\Repositories;

use App\Domain\Auth\Contracts\UserRepositoryInterface;
use App\Domain\Auth\Entities\User as DomainUser;
use App\Domain\Auth\ValueObjects\Email;
use App\Domain\Auth\ValueObjects\Password;
use App\Models\User as EloquentUser;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(string $id): ?DomainUser
    {
        $eloquentUser = EloquentUser::find($id);
        
        if (!$eloquentUser) {
            return null;
        }

        return $this->toDomainEntity($eloquentUser);
    }

    public function findByEmail(Email $email): ?DomainUser
    {
        $eloquentUser = EloquentUser::where('email', $email->getValue())->first();
        
        if (!$eloquentUser) {
            return null;
        }

        return $this->toDomainEntity($eloquentUser);
    }

    public function save(DomainUser $user): void
    {
        $eloquentUser = EloquentUser::find($user->getId());
        
        if (!$eloquentUser) {
            $eloquentUser = new EloquentUser();
            $eloquentUser->id = $user->getId();
        }

        $eloquentUser->name = $user->getName();
        $eloquentUser->email = $user->getEmail()->getValue();
        $eloquentUser->password = $user->getPassword()->getHashedValue();
        $eloquentUser->save();
    }

    public function delete(string $id): void
    {
        EloquentUser::destroy($id);
    }

    public function emailExists(Email $email): bool
    {
        return EloquentUser::where('email', $email->getValue())->exists();
    }

    private function toDomainEntity(EloquentUser $eloquentUser): DomainUser
    {
        return new DomainUser(
            id: $eloquentUser->id,
            name: $eloquentUser->name,
            email: new Email($eloquentUser->email),
            password: Password::fromHash($eloquentUser->password),
            roles: [],
            createdAt: $eloquentUser->created_at ? new \DateTimeImmutable($eloquentUser->created_at) : null,
            updatedAt: $eloquentUser->updated_at ? new \DateTimeImmutable($eloquentUser->updated_at) : null
        );
    }
}