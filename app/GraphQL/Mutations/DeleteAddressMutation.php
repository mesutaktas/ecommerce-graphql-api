<?php

namespace App\GraphQL\Mutations;

use App\Models\Address;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Illuminate\Support\Facades\DB;

class DeleteAddressMutation
{
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->user();
        
        if (!$user) {
            throw new \Exception('Unauthenticated');
        }

        $addressId = $args['id'];

        $address = Address::where('id', $addressId)
            ->where('user_id', $user->id)
            ->first();

        if (!$address) {
            throw new \Exception('Address not found or access denied');
        }

        return DB::transaction(function () use ($address, $user) {
            $wasDefault = $address->is_default;
            $deletedAddress = $address->replicate();
            
            $address->delete();

            // If the deleted address was default, make another address default
            if ($wasDefault) {
                $nextAddress = Address::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->first();
                
                if ($nextAddress) {
                    $nextAddress->update(['is_default' => true]);
                }
            }

            return $deletedAddress;
        });
    }
}