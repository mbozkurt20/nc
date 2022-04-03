<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Factory::create();
        for ($i=0; $i<=5; $i++){
            $user = new User();
            $user['full_name'] = $faker->name;
            $user['job'] = 'Developer';
            $user['email'] = $faker->email;
            $user['username'] = $faker->userName;
            $user['password'] = Hash::make('123456789');
            $user->save();
        }
    }
}
