<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\User\UserDetail;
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

            UserDetail::create([
                'user_id' => $user->id,
                'country' => 'Turkey',
                'countryCode' => '3300',
                'region' => 'deneme',
                'regionName' => 'deneme',
                'zip' =>1233,
                'ip_address' => '192.166.12.2'
            ]);
        }
    }
}
