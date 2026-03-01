<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;
use App\Models\User;
use App\Models\Customer;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        // Create admin user 'Admin' if not exists
        if (!User::where('email', 'Admin@gmail.com')->exists()) {
            $admin = new User();
            $admin->name = 'Admin';
            $admin->email = 'Admin@gmail.com';
            $admin->password = bcrypt('Admin@1234');
            $admin->role = 'Admin';
            $admin->profile_image = 'default.png';
            $admin->save();

            $adminCustomer = new Customer();
            $adminCustomer->title = 'Mr.';
            $adminCustomer->fname = 'Admin';
            $adminCustomer->lname = '';
            $adminCustomer->addressline = 'Admin Address';
            $adminCustomer->town = 'AdminTown';
            $adminCustomer->phone = '09123456789';
            $adminCustomer->user_id = $admin->id;
            $adminCustomer->save();
        }

        // Create user 'dion' if not exists
        if (!User::where('email', 'dion@gmail.com')->exists()) {
            $user = new User();
            $user->name = 'Dion';
            $user->email = 'dion@gmail.com';
            $user->password = bcrypt('user12345');
            $user->profile_image = 'default.png';
            $user->save();

            $customer = new Customer();
            $customer->title = 'Mr.';
            $customer->fname = 'Dion';
            $customer->lname = '';
            $customer->addressline = 'User Address';
            $customer->town = 'UserTown';
            $customer->phone = '09123456780';
            $customer->user_id = $user->id;
            $customer->save();
        }

        for ($i = 0; $i < 25; $i++) {
            $fname = $faker->firstName();
            $lname = $faker->lastName();
            $user = new User();
            $user->name = $fname . ' ' . $lname;
            $user->email = strtolower($fname . '.' . $lname . '@gmail.com'); 
            $user->password = bcrypt('password');
            $user->profile_image = 'default.png';
            $user->save();
        
            $towns = [
                'Taguig' => 'Bonifacio Global City, Taguig',
                'Makati' => 'Ayala Avenue, Makati',
                'Las Pinas' => 'Alabang-Zapote Road, Las Pinas',
                'Pasay' => 'Ninoy Aquino International Airport, Pasay',
                'Muntinlupa' => 'Alabang, Muntinlupa',
                'Pateros' => 'Sta. Ana, Pateros',
            ];
        
            $town = $faker->randomElement(array_keys($towns));
            $addressline = $towns[$town];

            $phone = $faker->phoneNumber;
            $phone = $faker->numerify('09#########');

            $customer = new Customer();
            $customer->title = $faker->randomElement(['Ms.', 'Mr.', 'Mrs.']);
            $customer->fname = $fname;
            $customer->lname = $lname;
            $customer->addressline = $addressline; 
            $customer->town = $town; 
           $customer->phone = $phone;
            $customer->user_id = $user->id;
            $customer->save();
        }
    }
}