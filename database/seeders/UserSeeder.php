<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADMINS
        |--------------------------------------------------------------------------
        */

        $admins = [

            [
                'name' => 'Admin One',
                'email' => 'admin1@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],

            [
                'name' => 'Admin Two',
                'email' => 'admin2@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],

            [
                'name' => 'Admin Three',
                'email' => 'admin3@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | STUDENTS
        |--------------------------------------------------------------------------
        */

        $students = [

            [
                'name' => 'John Mwangi',
                'email' => 'john@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Mary Wanjiku',
                'email' => 'mary@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Kevin Otieno',
                'email' => 'kevin@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Brian Kiptoo',
                'email' => 'brian@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Faith Achieng',
                'email' => 'faith@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Daniel Kimani',
                'email' => 'daniel@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Mercy Chebet',
                'email' => 'mercy@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Peter Kamau',
                'email' => 'peter@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Susan Njeri',
                'email' => 'susan@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'James Mutiso',
                'email' => 'james@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Naomi Atieno',
                'email' => 'naomi@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Victor Maina',
                'email' => 'victor@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Sharon Jelagat',
                'email' => 'sharon@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Collins Ouma',
                'email' => 'collins@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Linet Jepkoech',
                'email' => 'linet@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Dennis Kariuki',
                'email' => 'dennis@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Purity Wambui',
                'email' => 'purity@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Chris Kiprono',
                'email' => 'chris@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Esther Moraa',
                'email' => 'esther@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

            [
                'name' => 'Samuel Odhiambo',
                'email' => 'samuel@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | INSERT ADMINS
        |--------------------------------------------------------------------------
        */

        foreach ($admins as $admin) {

            User::updateOrCreate(

                ['email' => $admin['email']],
                $admin

            );
        }

        /*
        |--------------------------------------------------------------------------
        | INSERT STUDENTS
        |--------------------------------------------------------------------------
        */

        foreach ($students as $student) {

            User::updateOrCreate(

                ['email' => $student['email']],
                $student

            );
        }
    }
}