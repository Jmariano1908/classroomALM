<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Services\MoodleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        

        if ($user->role !== 'teacher') {
            $subjects = Subject::all(); // Admin sees all
        } else {
            $subjects = $user->subjects;
        }

        return view('teacher.courses', compact('subjects'));



        return view('teacher.courses', compact('subjects'));
    }
}
