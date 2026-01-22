<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\student;
class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = collect(
            [
             [
                'name'=>'Ateeq',
                'email'=>'ateeq@gmail.com'
             ],
            [ 'name'=>'Tayyab',
             'email'=>'tayyab@gmail.com'
            ]
            ]
        );
        $students->each(function($student){
         student::insert($student);
        });
    //    student::create([
    //     'name'=>'anees',
    //     'email'=>'anees@gmail.com',

    //    ]);
    }
}
