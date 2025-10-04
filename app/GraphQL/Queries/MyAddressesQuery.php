<?php

namespace App\GraphQL\Queries;

use App\Models\Address;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class MyAddressesQuery
{
    public function __invoke($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->user();
        
        if (!$user) {
            throw new \Exception('Unauthenticated');
        }

        return Address::where('user_id', $user->id)
            ->with(['user']) // Eager load user relationship if needed
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}