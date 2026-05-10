<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Address;
use Illuminate\Support\Str;

class MembersSeeder extends Seeder
{
    public function run(): void
    {
        $memberA = Member::firstOrCreate([
            'email' => 'john@example.com',
        ], [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'username' => 'john',
            'password' => '123123',
            'role' => 'admin',
            'date_of_birth' => '1990-01-01',
            'referral_code' => Str::random(10),
            'referred_by_id' => null,
        ]);

        // Create addresses for member A if they don't exist
        if ($memberA->addresses()->count() === 0) {
            Address::create([
                'member_id' => $memberA->id,
                'address_type_id' => 1, // Residential Address
                'street_address' => '123 Main Street',
                'city' => 'New York',
                'state' => 'NY',
                'postal_code' => '10001',
                'country' => 'USA',
            ]);

            Address::create([
                'member_id' => $memberA->id,
                'address_type_id' => 2, // Correspondence Address
                'street_address' => '456 Business Ave',
                'city' => 'New York',
                'state' => 'NY',
                'postal_code' => '10002',
                'country' => 'USA',
            ]);
        }

        $memberB = Member::firstOrCreate([
            'email' => 'jane@example.com',
        ], [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane@example.com',
            'phone' => '0987654321',
            'username' => 'jane',
            'password' => '123123',
            'role' => 'user',
            'date_of_birth' => '1992-02-02',
            'referral_code' => Str::random(10),
            'referred_by_id' => $memberA->id,
        ]);

        // Create addresses for member B if they don't exist
        if ($memberB->addresses()->count() === 0) {
            Address::create([
                'member_id' => $memberB->id,
                'address_type_id' => 1, // Residential Address
                'street_address' => '789 Oak Street',
                'city' => 'Los Angeles',
                'state' => 'CA',
                'postal_code' => '90210',
                'country' => 'USA',
            ]);
        }

        $memberC = Member::firstOrCreate([
            'email' => 'bob@example.com',
        ], [
            'first_name' => 'Bob',
            'last_name' => 'Johnson',
            'email' => 'bob@example.com',
            'phone' => '1122334455',
            'username' => 'bob',
            'password' => '123',
            'role' => 'user',
            'date_of_birth' => '1985-03-03',
            'referral_code' => Str::random(10),
            'referred_by_id' => $memberB->id,
        ]);

        // Create addresses for member C if they don't exist
        if ($memberC->addresses()->count() === 0) {
            Address::create([
                'member_id' => $memberC->id,
                'address_type_id' => 1, // Residential Address
                'street_address' => '321 Pine Street',
                'city' => 'Chicago',
                'state' => 'IL',
                'postal_code' => '60601',
                'country' => 'USA',
            ]);

            Address::create([
                'member_id' => $memberC->id,
                'address_type_id' => 2, // Correspondence Address
                'street_address' => '654 Elm Avenue',
                'city' => 'Chicago',
                'state' => 'IL',
                'postal_code' => '60602',
                'country' => 'USA',
            ]);
        }

        $memberD = Member::firstOrCreate([
            'email' => 'alice@example.com',
        ], [
            'first_name' => 'Alice',
            'last_name' => 'Williams',
            'email' => 'alice@example.com',
            'phone' => '5566778899',
            'username' => 'alice',
            'password' => '123',
            'role' => 'user',
            'date_of_birth' => '1995-04-04',
            'referral_code' => Str::random(10),
            'referred_by_id' => $memberB->id,
        ]);

        // Create addresses for member D if they don't exist
        if ($memberD->addresses()->count() === 0) {
            Address::create([
                'member_id' => $memberD->id,
                'address_type_id' => 1, // Residential Address
                'street_address' => '987 Maple Drive',
                'city' => 'Houston',
                'state' => 'TX',
                'postal_code' => '77001',
                'country' => 'USA',
            ]);
        }

        $memberE = Member::firstOrCreate([
            'email' => 'charlie@example.com',
        ], [
            'first_name' => 'Charlie',
            'last_name' => 'Brown',
            'email' => 'charlie@example.com',
            'phone' => '9988776655',
            'username' => 'charlie',
            'password' => '123',
            'role' => 'user',
            'date_of_birth' => '1988-05-05',
            'referral_code' => Str::random(10),
            'referred_by_id' => $memberD->id,
        ]);

        // Create addresses for member E if they don't exist
        if ($memberE->addresses()->count() === 0) {
            Address::create([
                'member_id' => $memberE->id,
                'address_type_id' => 1, // Residential Address
                'street_address' => '147 Cedar Lane',
                'city' => 'Phoenix',
                'state' => 'AZ',
                'postal_code' => '85001',
                'country' => 'USA',
            ]);

            Address::create([
                'member_id' => $memberE->id,
                'address_type_id' => 2, // Correspondence Address
                'street_address' => '258 Birch Boulevard',
                'city' => 'Phoenix',
                'state' => 'AZ',
                'postal_code' => '85002',
                'country' => 'USA',
            ]);
        }
    }
}
