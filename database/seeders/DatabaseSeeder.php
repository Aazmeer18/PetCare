<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
       // Admin user create karna (agar pehle se nahi hai)
if (!\App\Models\User::where('email', 'admin@gmail.com')->exists()) {
    \App\Models\User::create([
        'name' => 'System Admin',
        'email' => 'admin@gmail.com',
        'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
        'role' => 9
    ]);
}


        // 2️⃣ ProductSeeder call karna
        $this->call([
            ProductSeeder::class,
        ]);

        // 3️⃣ CareOptionSeeder call karna
        $this->call([
            CareOptionSeeder::class,
        ]);
    }
}
