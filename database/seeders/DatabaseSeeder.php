<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        \App\Models\User::factory()->create([
            'name' => 'عبد الله',
            'User_Name'=>'kkkkk',
            'role_id'=>1,
            'email' => 'admin@admin.com',
            'password'=>Hash::make('11111111'),
            'Date'=>now(),
            'Phone_Number'=>'23',
            'Location'=>'aa',
            'Account_Status'=>1,
        ]);
        \App\Models\User::factory()->create([
            'name' => ' محمد',
            'User_Name'=>'fffff',
            'role_id'=>2,
            'email' => 'admin2@admin.com',
            'password'=>Hash::make('11111111'),
            'Date'=>now(),
            'Phone_Number'=>'23',
            'Location'=>'aa',
            'Account_Status'=>1,
        ]);
        $roles = ['أدمن', 'موظف', 'باحث عن عمل', 'شركة','زائر'];

        foreach ($roles as $role) {
            \App\Models\Role::factory()->create([
                'name' => $role
            ]);
        }
        
    }
}
