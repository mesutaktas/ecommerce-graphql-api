<?php

namespace App\GraphQL\Mutations;

use App\Models\Address;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Illuminate\Support\Facades\DB;

class UpdateAddressMutation
{
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->user();
        
        if (!$user) {
            throw new \Exception('Unauthenticated');
        }

        $addressId = $args['id'];
        $input = $args['input'];

        $address = Address::where('id', $addressId)
            ->where('user_id', $user->id)
            ->first();

        if (!$address) {
            throw new \Exception('Address not found or access denied');
        }

        return DB::transaction(function () use ($address, $input, $user) {
            // If this address is set as default, unset other default addresses
            if (isset($input['is_default']) && $input['is_default']) {
                Address::where('user_id', $user->id)
                    ->where('id', '!=', $address->id)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }

            Address::where('id', $address->id)->update($input);
            
            return Address::find($address->id);
        });
    }
}