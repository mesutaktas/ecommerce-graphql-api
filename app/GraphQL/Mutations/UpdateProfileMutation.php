<?php

namespace App\GraphQL\Mutations;

use App\Application\Auth\Commands\UpdateProfileCommand;
use App\Application\Auth\Commands\ChangePasswordCommand;
use App\Application\Auth\UseCases\UpdateProfileUseCase;
use App\Application\Auth\UseCases\ChangePasswordUseCase;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UpdateProfileMutation
{
    public function __construct(
        private UpdateProfileUseCase $updateProfileUseCase,
        private ChangePasswordUseCase $changePasswordUseCase
    ) {}

    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->user();
        
        if (!$user) {
            throw new \Exception('Unauthenticated');
        }

        $input = $args['input'];

        try {
            // Handle password change separately if provided
            if (isset($input['password'])) {
                if (!isset($input['current_password'])) {
                    throw ValidationException::withMessages([
                        'current_password' => ['Mevcut şifre gerekli.']
                    ]);
                }

                if (!isset($input['password_confirmation']) || $input['password'] !== $input['password_confirmation']) {
                    throw ValidationException::withMessages([
                        'password_confirmation' => ['Şifre onayı eşleşmiyor.']
                    ]);
                }

                $changePasswordCommand = new ChangePasswordCommand(
                    userId: $user->id,
                    currentPassword: $input['current_password'],
                    newPassword: $input['password']
                );

                $this->changePasswordUseCase->execute($changePasswordCommand);
            }

            // Handle profile update (name and/or email)
            if (isset($input['name']) || isset($input['email'])) {
                // Validate current password if changing email
                if (isset($input['email']) && $input['email'] !== $user->email) {
                    if (!isset($input['current_password'])) {
                        throw ValidationException::withMessages([
                            'current_password' => ['E-posta değiştirmek için mevcut şifre gerekli.']
                        ]);
                    }
                }

                $updateProfileCommand = new UpdateProfileCommand(
                    userId: $user->id,
                    name: $input['name'] ?? null,
                    email: $input['email'] ?? null
                );

                $this->updateProfileUseCase->execute($updateProfileCommand);
            }

            // Return updated user
            return User::find($user->id);

        } catch (\App\Domain\Auth\Exceptions\UserNotFoundException $e) {
            throw new \Exception($e->getMessage());
        } catch (\App\Domain\Auth\Exceptions\InvalidCredentialsException $e) {
            throw ValidationException::withMessages([
                'current_password' => [$e->getMessage()]
            ]);
        } catch (\App\Domain\Auth\Exceptions\EmailAlreadyExistsException $e) {
            throw ValidationException::withMessages([
                'email' => [$e->getMessage()]
            ]);
        }
    }
}