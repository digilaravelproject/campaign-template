<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ThemeCustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['theme_slug' => 'veena-new', 'name' => 'Darshan Veena', 'email' => 'darshanveena@gmail.com', 'password' => 'veena@123'],
            ['theme_slug' => 'hyper', 'name' => 'Darshan Hyper', 'email' => 'darshanhyper@gmail.com', 'password' => 'hyper@123'],
            ['theme_slug' => 'minimal', 'name' => 'Darshan Minimal', 'email' => 'darshanminimal@gmail.com', 'password' => 'minimal@123'],
            ['theme_slug' => 'precious', 'name' => 'Darshan Precious', 'email' => 'darshanprecious@gmail.com', 'password' => 'precious@123'],
        ];

        foreach ($customers as $customer) {
            User::withoutGlobalScope('theme')->updateOrCreate(
                ['theme_slug' => $customer['theme_slug'], 'email' => $customer['email']],
                ['name' => $customer['name'], 'password' => Hash::make($customer['password'])]
            );
        }
    }
}
