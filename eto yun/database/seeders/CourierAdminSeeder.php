<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CourierAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure the courier_admin role exists
        if (!Role::where('name', 'courier_admin')->exists()) {
            Role::create(['name' => 'courier_admin']);
        }

        $couriers = [
            [
                'name' => 'LBC Express',
                'email' => 'contact@lbcexpress.com',
                'username' => 'lbc_admin',
                'phone_number' => '0917-123-4567',
                'courier_name' => 'LBC Express',
                'address' => 'LBC Main Office, Manila',
                'gender' => 'Male',
                'password' => Hash::make('password123'),
                'point_of_contact' => 'Juan Dela Cruz',
            ],
            [
                'name' => 'J&T Express',
                'email' => 'support@jtexpress.ph',
                'username' => 'jt_admin',
                'phone_number' => '0918-234-5678',
                'courier_name' => 'J&T Express',
                'address' => 'J&T Main Office, Manila',
                'gender' => 'Female',
                'password' => Hash::make('password123'),
                'point_of_contact' => 'Maria Santos',
            ],
            [
                'name' => 'Grab Express',
                'email' => 'help@grab.com',
                'username' => 'grab_admin',
                'phone_number' => '0920-345-6789',
                'courier_name' => 'Grab Express',
                'address' => 'Grab Main Office, Manila',
                'gender' => 'Male',
                'password' => Hash::make('password123'),
                'point_of_contact' => 'Jose Rizal',
            ],
        ];

        foreach ($couriers as $courier) {
            $user = User::updateOrCreate(
                ['email' => $courier['email']],
                [
                    'name' => $courier['name'],
                    'username' => $courier['username'],
                    'phone_number' => $courier['phone_number'],
                    'courier_name' => $courier['courier_name'],
                    'address' => $courier['address'],
                    'gender' => $courier['gender'],
                    'password' => $courier['password'],
                ]
            );
            $user->assignRole('courier_admin');
        }
    }
}
