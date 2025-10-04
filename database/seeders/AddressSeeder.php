<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all users
        $users = User::all();
        
        // Create addresses for each user
        foreach ($users as $user) {
            // Create a default home address for each user
            Address::factory()->forUser($user)->home()->default()->create();
            
            // 70% chance to create a work address
            if (rand(1, 100) <= 70) {
                Address::factory()->forUser($user)->work()->create();
            }
            
            // 50% chance to create a billing address
            if (rand(1, 100) <= 50) {
                Address::factory()->forUser($user)->billing()->create();
            }
            
            // 60% chance to create a shipping address
            if (rand(1, 100) <= 60) {
                Address::factory()->forUser($user)->shipping()->create();
            }
        }
        
        // Create some additional random addresses
        Address::factory(20)->create();
    }
}