<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'role_id'   => '1',
                'name'      => 'Mr. Admin',
                'email'     => 'admin@gmail.com',
                'nid'       => '1016227190',
                'contact'   => '01670605075',
                'password'  => bcrypt('11223344'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'landlord'],
            [
                'role_id'   => '2',
                'name'      => 'Mr. Landlord',
                'email'     => 'landlord@gmail.com',
                'nid'       => '1016227150',
                'contact'   => '01970605076',
                'password'  => bcrypt('11223344'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'renter'],
            [
                'role_id'   => '3',
                'name'      => 'Mr. Renter',
                'email'     => 'renter@gmail.com',
                'nid'       => '1016227180',
                'contact'   => '01870605075',
                'password'  => bcrypt('11223344'),
            ]
        );
    }
}
