<?php

namespace App\GraphQL\Mutations;

use App\Application\Auth\Commands\RegisterUserCommand;
use App\Application\Auth\Commands\LoginUserCommand;
use App\Application\Auth\UseCases\RegisterUserUseCase;
use App\Application\Auth\UseCases\LoginUserUseCase;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthMutation
{
    public function __construct(
        private RegisterUserUseCase $registerUserUseCase,
        private LoginUserUseCase $loginUserUseCase
    ) {}

    public function register($_, array $args)
    {
        Log::info('Register mutation called', $args);
        
        // Password confirmation validation
        if ($args['password'] !== $args['password_confirmation']) {
            throw ValidationException::withMessages([
                'password_confirmation' => ['Şifre onayı eşleşmiyor.'],
            ]);
        }
        
        try {
            $command = new RegisterUserCommand(
                name: $args['name'],
                email: $args['email'],
                password: $args['password']
            );

            $domainUser = $this->registerUserUseCase->execute($command);
            
            // Find the Eloquent user for token creation
            $eloquentUser = User::where('email', $domainUser->getEmail()->getValue())->first();
            $tokenResult = $eloquentUser->createToken('E-Commerce GraphQL API');

            return [
                'access_token' => $tokenResult->accessToken,
                'token_type' => 'Bearer',
                'expires_in' => 86400, // 24 saat
                'user' => $eloquentUser,
            ];
        } catch (\App\Domain\Auth\Exceptions\EmailAlreadyExistsException $e) {
            throw ValidationException::withMessages([
                'email' => [$e->getMessage()],
            ]);
        }
    }

    public function login($_, array $args)
    {
        try {
            $command = new LoginUserCommand(
                email: $args['email'],
                password: $args['password']
            );

            $domainUser = $this->loginUserUseCase->execute($command);
            
            // Find the Eloquent user for token creation
            $eloquentUser = User::where('email', $domainUser->getEmail()->getValue())->first();
            $tokenResult = $eloquentUser->createToken('E-Commerce GraphQL API');

            return [
                'access_token' => $tokenResult->accessToken,
                'token_type' => 'Bearer',
                'expires_in' => 86400, // 24 saat
                'user' => $eloquentUser,
            ];
        } catch (\App\Domain\Auth\Exceptions\UserNotFoundException $e) {
            throw ValidationException::withMessages([
                'email' => [$e->getMessage()],
            ]);
        } catch (\App\Domain\Auth\Exceptions\InvalidCredentialsException $e) {
            throw ValidationException::withMessages([
                'email' => [$e->getMessage()],
            ]);
        }
    }

    public function logout($_, array $args)
    {
        /** @var User $user */
        $user = Auth::guard('api')->user();
        
        if ($user) {
            $user->tokens()->delete();
            return true;
        }

        return false;
    }

    public function refresh($_, array $args)
    {
        /** @var User $user */
        $user = Auth::guard('api')->user();
        
        if (!$user) {
            throw ValidationException::withMessages([
                'token' => ['Geçersiz token.'],
            ]);
        }

        // Revoke current token
        $user->tokens()->delete();

        // Create new token
        $tokenResult = $user->createToken('E-Commerce GraphQL API');

        return [
            'access_token' => $tokenResult->accessToken,
            'token_type' => 'Bearer',
            'expires_in' => 86400, // 24 saat
            'user' => $user,
        ];
    }
}