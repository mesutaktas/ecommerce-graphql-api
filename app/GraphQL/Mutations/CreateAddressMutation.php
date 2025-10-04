<?php

namespace App\GraphQL\Mutations;

use App\Models\Address;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Illuminate\Support\Facades\DB;

class CreateAddressMutation
{
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->user();
        
        if (!$user) {
            throw new \Exception('Unauthenticated');
        }

        $input = $args['input'];
        $input['user_id'] = $user->id;

        return DB::transaction(function () use ($input, $user) {
            // If this address is set as default, unset other default addresses
            if (isset($input['is_default']) && $input['is_default']) {
                Address::where('user_id', $user->id)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }

            // If this is the user's first address, make it default
            $addressCount = Address::where('user_id', $user->id)->count();
            if ($addressCount === 0) {
                $input['is_default'] = true;
            }

            return Address::create($input);
        });
    }
}