<?php

namespace App\Domain\Auth\ValueObjects;

class Password
{
    private string $hashedValue;

    public function __construct(string $password, bool $isHashed = false)
    {
        if ($isHashed) {
            $this->hashedValue = $password;
        } else {
            $this->validatePassword($password);
            $this->hashedValue = password_hash($password, PASSWORD_DEFAULT);
        }
    }

    private function validatePassword(string $password): void
    {
        if (strlen($password) < 8) {
            throw new \InvalidArgumentException('Şifre en az 8 karakter olmalıdır');
        }
    }

    public function getHashedValue(): string
    {
        return $this->hashedValue;
    }

    public static function fromHash(string $hashedValue): self
    {
        $instance = new self('');
        $instance->hashedValue = $hashedValue;
        return $instance;
    }

    public function equals(Password $other): bool
    {
        return $this->hashedValue === $other->hashedValue;
    }

    public function verify(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->hashedValue);
    }
}