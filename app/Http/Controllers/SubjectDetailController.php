<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubjectDetailController extends Controller
{
    public function show(Subject $subject)
    {
        $this->authorizeSubject($subject);
        
        $subject->load(['posts.user', 'materials.user']);

        return view('subject.show', compact('subject'));
    }


    public function addStudent(Request $request, Subject $subject)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();
        
        $subject->users()->syncWithoutDetaching([$user->id => ['role' => 'student']]);

        return back()->with('success', 'Alumno agregado al curso!');
    }

    private function authorizeSubject(Subject $subject)
    {
        $user = Auth::user();
        if ($user->role !== 'teacher') {
            abort(403);
        }
    }

}

