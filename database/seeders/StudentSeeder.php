<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'li4',    'score' => 80],
            ['name' => 'wang5',  'score' => 83],
            ['name' => 'zhang1', 'score' => 67],
            ['name' => 'zhang2', 'score' => 68],
            ['name' => 'zhang3', 'score' => 69],
            ['name' => 'zhang4', 'score' => 70],
            ['name' => 'zhang5', 'score' => 71],
            ['name' => 'zhang6', 'score' => 72],
            ['name' => 'zhao1',  'score' => 88],
            ['name' => 'zhao2',  'score' => 91],
            ['name' => 'sun1',   'score' => 75],
            ['name' => 'sun2',   'score' => 63],
            ['name' => 'qian1',  'score' => 84],
            ['name' => 'qian2',  'score' => 59],
            ['name' => 'zhou1',  'score' => 93],
            ['name' => 'zhou2',  'score' => 77],
            ['name' => 'wu1',    'score' => 66],
            ['name' => 'wu2',    'score' => 71],
            ['name' => 'zheng1', 'score' => 82],
        ];
        foreach ($students as $s) {
            Student::create($s);
        }
    }
}
