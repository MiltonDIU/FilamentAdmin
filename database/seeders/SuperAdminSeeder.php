<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    //if not create automatically super admin or not assign as a super admin then run this seed file after this command
    //php artisan shield:install
    public function run()
    {
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'milton2913@gmail.com',
            'password' => bcrypt('123456789'),
        ]);
        $user->assignRole('super_admin');
    }
}


