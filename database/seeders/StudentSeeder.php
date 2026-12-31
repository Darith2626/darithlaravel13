<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{ 
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('students')->insert([
            [
                'studentname' => 'Tha Darith',
                'gender' => 'Male',
                'age' => 24,
                'dob' => '2002-12-20',
                'subject' => 'Web Project',
                'payment' => 1500.00,
                'phone' => '010264842',
                'email' => 'darith@gmail.com'
            ],
            [
                'studentname' => 'Tha Daroth',
                'gender' => 'Male',
                'age' => 13,
                'dob' => '2013-12-20',
                'subject' => 'Python ',
                'payment' => 1000.00,
                'phone' => '010264852',
                'email' => 'daroth@gmail.com'
            ],
            [
                'studentname' => 'Tha Dara',
                'gender' => 'Male',
                'age' => 20,
                'dob' => '2006-12-20',
                'subject' => 'Java',
                'payment' => 1200.00,
                'phone' => '010264862',
                'email' => 'dara@gmail.com'
            ]
        ]);
    }
}
