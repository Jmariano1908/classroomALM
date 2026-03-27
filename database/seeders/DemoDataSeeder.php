<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Subject;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        User::truncate();
        Subject::truncate();
        Assignment::truncate();
        Submission::truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        // Admin
        $admin = User::create([
            'name' => 'Admin UPEMOR',
            'email' => 'admin@upemor.com',
            'password' => Hash::make('upemor123'),
            'role' => 'admin',
        ]);

        // Teacher
        $teacher = User::create([
            'name' => 'Prof. María García',
            'email' => 'prof.garcia@upemor.com',
            'password' => Hash::make('upemor123'),
            'role' => 'teacher',
        ]);


        // Student
        $student = User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan.perez@upemor.com',
            'password' => Hash::make('upemor123'),
            'role' => 'student',
        ]);

        // Subject
        $math = Subject::create([
            'moodle_course_id' => 1,
            'name' => 'Matemáticas Aplicadas',
            'shortname' => 'MAT101',
            'summary' => 'Cursos de matemáticas para ingeniería UPEMOR.',
        ]);

        // Pivot table (assume subject_user exists)
        DB::table('subject_user')->insertOrIgnore([
            ['subject_id' => $math->id, 'user_id' => $teacher->id],
            ['subject_id' => $math->id, 'user_id' => $student->id],
        ]);


        // Assignment
        $assignment = Assignment::create([
            'subject_id' => $math->id,
            'user_id' => $teacher->id,
            'title' => 'Tarea 1: Cálculo Integral',
            'description' => 'Resolver ejercicios 1-10 capítulo 5.',
            'due_date' => now()->addDays(7),
        ]);


        // Submission
        Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
            'file_path' => 'submissions/tarea1.pdf',
            'score' => null,
            'status' => 'submitted',
        ]);



        echo "✅ Demo data created!\n";
        echo "👨‍🏫 Teacher: prof.garcia@upemor.com / upemor123\n";
        echo "👨 Student: juan.perez@upemor.com / upemor123\n";
        echo "📚 Curso: Matemáticas ID {$math->id}\n";
        echo "📝 http://127.0.0.1:8000/login → dashboard → teacher/courses → subjects/1\n";
    }
}

