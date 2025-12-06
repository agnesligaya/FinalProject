<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Models\User;

class AssignmentController extends Controller
{
    /**
     * Display the specified assignment.
     *
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\View\View
     */
    public function show(Course $course, Assignment $assignment)
    {
        $user = auth()->user();
        
        // Check if user has access to this assignment
        if (!$user->isAdmin() && !$user->isInstructor() && !$user->enrolledCourses()->where('course_id', $course->id)->exists()) {
            abort(403, 'Unauthorized access to this assignment.');
        }

        // Check if assignment belongs to the course
        if ($assignment->course_id !== $course->id) {
            abort(404, 'Assignment not found in this course.');
        }

        if ($user->isStudent()) {
            $submission = $assignment->submissions()->where('student_id', $user->id)->first();
            return view('assignments.show', compact('course', 'assignment', 'submission'));
        }

        // For instructors and admins, show all submissions
        $submissions = $assignment->submissions()->with('student')->orderBy('created_at', 'desc')->get();
        
        $stats = [
            'totalSubmissions' => $submissions->count(),
            'gradedSubmissions' => $submissions->whereNotNull('score')->count(),
            'averageScore' => $submissions->whereNotNull('score')->avg('score'),
        ];

        return view('assignments.show', compact('course', 'assignment', 'submissions', 'stats'));
    }

    /**
     * Show the form for creating a new assignment.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\View\View
     */
    public function create(Course $course)
    {
        $this->authorize('create', [Assignment::class, $course]);
        
        return view('assignments.create', compact('course'));
    }

    /**
     * Store a newly created assignment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, Course $course)
    {
        $this->authorize('create', [Assignment::class, $course]);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date|after:today',
            'max_score' => 'required|integer|min:1',
        ]);

        $validated['course_id'] = $course->id;
        $validated['status'] = 'active';

        Assignment::create($validated);

        return redirect()->route('courses.show', $course)->with('success', 'Assignment created successfully.');
    }

    /**
     * Show the form for editing the specified assignment.
     *
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\View\View
     */
    public function edit(Course $course, Assignment $assignment)
    {
        $this->authorize('update', $assignment);
        
        return view('assignments.edit', compact('course', 'assignment'));
    }

    /**
     * Update the specified assignment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Course $course, Assignment $assignment)
    {
        $this->authorize('update', $assignment);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
            'max_score' => 'required|integer|min:1',
            'status' => 'required|in:active,completed,overdue,draft',
        ]);

        $assignment->update($validated);

        return redirect()->route('courses.show', $course)->with('success', 'Assignment updated successfully.');
    }

    /**
     * Remove the specified assignment from storage.
     *
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Course $course, Assignment $assignment)
    {
        $this->authorize('delete', $assignment);

        $assignment->delete();

        return redirect()->route('courses.show', $course)->with('success', 'Assignment deleted successfully.');
    }

    /**
     * Submit an assignment.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submit(Request $request, Course $course, Assignment $assignment)
    {
        $this->authorize('submit', $assignment);

        $user = auth()->user();

        // Check if user is enrolled in the course
        if (!$user->enrolledCourses()->where('course_id', $course->id)->exists()) {
            abort(403, 'You must be enrolled in this course to submit assignments.');
        }

        // Check if assignment is still active
        if ($assignment->status !== 'active') {
            abort(403, 'This assignment is no longer accepting submissions.');
        }

        $validated = $request->validate([
            'content' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240', // 10MB max
        ]);

        // Check if user already has a submission
        $existingSubmission = $assignment->submissions()->where('student_id', $user->id)->first();

        if ($existingSubmission) {
            // Update existing submission
            $existingSubmission->update([
                'content' => $validated['content'],
                'file_path' => $request->hasFile('file') ? $request->file('file')->store('submissions') : $existingSubmission->file_path,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);
        } else {
            // Create new submission
            $submission = new Submission([
                'content' => $validated['content'],
                'file_path' => $request->hasFile('file') ? $request->file('file')->store('submissions') : null,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            $assignment->submissions()->save($submission);
        }

        return redirect()->route('assignments.show', [$course, $assignment])->with('success', 'Assignment submitted successfully.');
    }

    /**
     * Grade a submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Assignment  $assignment
     * @param  \App\Models\Submission  $submission
     * @return \Illuminate\Http\RedirectResponse
     */
    public function grade(Request $request, Course $course, Assignment $assignment, Submission $submission)
    {
        $this->authorize('grade', $assignment);

        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:' . $assignment->max_score,
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'],
            'status' => 'graded',
            'graded_at' => now(),
        ]);

        return redirect()->route('assignments.show', [$course, $assignment])->with('success', 'Submission graded successfully.');
    }
}