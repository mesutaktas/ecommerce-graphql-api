<?php

namespace App\Domain\Auth\Services;

use App\Domain\Auth\Contracts\UserRepositoryInterface;
use App\Domain\Auth\Entities\User;
use App\Domain\Auth\ValueObjects\Email;
use App\Domain\Auth\ValueObjects\Password;
use App\Domain\Auth\Exceptions\UserNotFoundException;
use App\Domain\Auth\Exceptions\InvalidCredentialsException;
use App\Domain\Auth\Exceptions\EmailAlreadyExistsException;

class AuthService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function register(string $name, string $email, string $password): User
    {
        $emailVO = new Email($email);
        
        if ($this->userRepository->emailExists($emailVO)) {
            throw new EmailAlreadyExistsException('Bu e-posta adresi zaten kullanılıyor');
        }

        $passwordVO = new Password($password);
        $user = new User(
            id: uniqid(),
            name: $name,
            email: $emailVO,
            password: $passwordVO
        );

        $this->userRepository->save($user);
        
        return $user;
    }

    public function authenticate(string $email, string $password): User
    {
        $emailVO = new Email($email);
        $user = $this->userRepository->findByEmail($emailVO);

        if (!$user) {
            throw new UserNotFoundException('Kullanıcı bulunamadı');
        }

        if (!$user->getPassword()->verify($password)) {
            throw new InvalidCredentialsException('Geçersiz kimlik bilgileri');
        }

        return $user;
    }

    public function updateProfile(string $userId, ?string $name = null, ?string $email = null): User
    {
        $user = $this->userRepository->findById($userId);
        
        if (!$user) {
            throw new UserNotFoundException('Kullanıcı bulunamadı');
        }

        if ($name !== null) {
            $user->updateName($name);
        }

        if ($email !== null) {
            $emailVO = new Email($email);
            
            if ($this->userRepository->emailExists($emailVO) && !$user->getEmail()->equals($emailVO)) {
                throw new EmailAlreadyExistsException('Bu e-posta adresi zaten kullanılıyor');
            }
            
            $user->updateEmail($emailVO);
        }

        $this->userRepository->save($user);
        
        return $user;
    }

    public function changePassword(string $userId, string $currentPassword, string $newPassword): User
    {
        $user = $this->userRepository->findById($userId);
        
        if (!$user) {
            throw new UserNotFoundException('Kullanıcı bulunamadı');
        }

        if (!$user->getPassword()->verify($currentPassword)) {
            throw new InvalidCredentialsException('Mevcut şifre yanlış');
        }

        $newPasswordVO = new Password($newPassword);
        $user->updatePassword($newPasswordVO);
        
        $this->userRepository->save($user);
        
        return $user;
    }
}