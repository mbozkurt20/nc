<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = [
            ['name' => 'Artist'],
            ['name' => 'Designer'],
            ['name' => 'Model'],
            ['name' => 'Developer'],
            ['name' => 'Consulting'],
            ['name' => 'Instructor'],
            ['name' => 'Photographer'],
            ['name' => 'Student'],
            ['name' => 'House Wife'],
            ['name' => 'Politician'],
            ['name' => 'Freelancer'],
            ['name' => 'Human Resources'],
            ['name' => 'Technician'],
            ['name' => 'Entrepreneur'],

        ];

        foreach ($datas as $data){
            Job::create($data);
        }
    }
}
