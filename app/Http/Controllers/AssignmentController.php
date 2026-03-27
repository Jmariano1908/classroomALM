<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Subject;
use App\Services\MoodleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index(Subject $subject)
    {
        $this->authorizeSubject($subject);
        
        $assignments = $subject->assignments()->with('submissions.student')->latest()->get();

        return view('subject.assignments', compact('subject', 'assignments'));
    }

    public function create(Subject $subject)
    {
        $this->authorizeSubject($subject);
        return view('assignments.create', compact('subject'));
    }

    public function store(Request $request, Subject $subject)
    {
        $this->authorizeSubject($subject);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after:now',
        ]);

        $subject->assignments()->create(array_merge($request->only('title', 'description', 'due_date'), [
            'user_id' => Auth::id(),
        ]));

        return redirect()->route('subjects.show', $subject)->with('success', 'Tarea creada');
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $this->authorizeStudent($assignment);

        $request->validate([
            'file' => 'required|file|max:10240', // 10MB
        ]);

        $path = $request->file('file')->store('submissions', 'public');

        $assignment->submissions()->updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'file_path' => $path,
                'status' => 'submitted',
            ]
        );

        return redirect()->back()->with('success', 'Entrega subida');
    }

    public function gradeForm(Assignment $assignment)
    {
        $this->authorizeTeacher($assignment);
        $assignment->load('submissions.student');
        return view('assignments.grade', compact('assignment'));
    }

    public function grade(Request $request, Submission $submission)
    {
        $this->authorizeTeacher($submission->assignment);

        $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $request->score,
            'feedback' => $request->feedback,
            'status' => 'graded',
        ]);

        return redirect()->back()->with('success', 'Calificación guardada');
    }

    private function authorizeSubject(Subject $subject)
    {
        if (Auth::user()->role !== 'teacher') {
            abort(403);
        }
    }

    private function authorizeStudent(Assignment $assignment)
    {
        if (Auth::user()->role !== 'student') {
            abort(403);
        }
    }

    private function authorizeTeacher(Assignment $assignment)
    {
        if (Auth::user()->role !== 'teacher') {
            abort(403);
        }
    }
}

