<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin']
        );

        Role::updateOrCreate(
            ['slug' => 'landlord'],
            ['name' => 'Landlord']
        );

        Role::updateOrCreate(
            ['slug' => 'renter'],
            ['name' => 'Renter']
        );
    }
}
