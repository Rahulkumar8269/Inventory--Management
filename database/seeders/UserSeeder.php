<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Define roles
        $roles = [
            'Admin',
            ];

        // Create roles and assign all permissions
        foreach ($roles as $roleName) {
            // Check if role already exists
            $role = Role::firstOrCreate(['name' => $roleName]);

            // Sync all permissions to the role
            $permissions = Permission::pluck('id')->all();
            $role->syncPermissions($permissions);
        }

        $users = [
            [
                'name' => 'Super',
                'last_name' => 'admin',
                'mobile' => '9926652353',
                'email' => 'admin@gmail.com',
                'user_type' => 'web',
                'address' => 'India',
                'role' => 'Admin'
            ],
            // [
            //     'name' => 'Mushal',
            //     'last_name' => 'Mahant',
            //     'mobile' => '9754561082',
            //     'email' => 'admin456@gmail.com',
            //     'user_type' => 'web',
            //     'address' => 'India',
            //     'role' => 'Operator'
            // ],
          

        ];

        // Create Users and Assign Roles
        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'last_name' => $userData['last_name'],
                'mobile' => $userData['mobile'],
                'email' => $userData['email'],
                'user_type' => $userData['user_type'],
                'address' => $userData['address'],
                'password' => Hash::make('Success2025$')
            ]);
            $user->assignRole($userData['role']);
        }
    }
}
