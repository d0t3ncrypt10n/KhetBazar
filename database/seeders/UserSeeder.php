<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@fairtrade.test',
            'phone' => '9000000001',
            'password' => 'password',
            'role' => 'admin',
            'is_verified' => true,
            'address' => 'Admin Office, Block A',
            'city' => 'New Delhi',
            'state' => 'Delhi',
        ]);

        // Verified Farmer
        User::create([
            'name' => 'Rajesh Kumar',
            'email' => 'farmer1@fairtrade.test',
            'phone' => '9000000002',
            'password' => 'password',
            'role' => 'farmer',
            'is_verified' => true,
            'address' => 'Village Rampur, Near Mandi',
            'city' => 'Ludhiana',
            'state' => 'Punjab',
            'upi_id' => 'rajesh@upi',
            'bank_details' => 'SBI A/C: 1234567890, IFSC: SBIN0001234',
        ]);

        // Unverified Farmer
        User::create([
            'name' => 'Suresh Patel',
            'email' => 'farmer2@fairtrade.test',
            'phone' => '9000000003',
            'password' => 'password',
            'role' => 'farmer',
            'is_verified' => false,
            'address' => 'Village Keshavpur',
            'city' => 'Amritsar',
            'state' => 'Punjab',
        ]);

        // Buyer 1
        User::create([
            'name' => 'Anita Sharma',
            'email' => 'buyer1@fairtrade.test',
            'phone' => '9000000004',
            'password' => 'password',
            'role' => 'buyer',
            'is_verified' => true,
            'address' => '42, MG Road',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
        ]);

        // Buyer 2
        User::create([
            'name' => 'Vikram Singh',
            'email' => 'buyer2@fairtrade.test',
            'phone' => '9000000005',
            'password' => 'password',
            'role' => 'buyer',
            'is_verified' => true,
            'address' => '15, Park Street',
            'city' => 'Pune',
            'state' => 'Maharashtra',
        ]);
    }
}
