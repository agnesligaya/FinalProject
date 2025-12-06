<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Enrollment;

class InstructorController extends Controller
{
    /**
     * Display the instructor dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $instructorId = auth()->id();
        
        // Get instructor statistics
        $stats = [
            'totalCourses' => Course::where('instructor_id', $instructorId)->count(),
            'totalAssignments' => Assignment::whereHas('course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->count(),
            'totalStudents' => Enrollment::whereHas('course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->distinct('student_id')->count('student_id'),
            'pendingSubmissions' => Submission::whereHas('assignment.course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->where('status', 'submitted')->count(),
            'gradedSubmissions' => Submission::whereHas('assignment.course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->where('status', 'graded')->count(),
        ];

        // Get recent assignments
        $recentAssignments = Assignment::whereHas('course', function($query) use ($instructorId) {
            $query->where('instructor_id', $instructorId);
        })->with('course')->orderBy('created_at', 'desc')->take(5)->get();

        // Get recent submissions
        $recentSubmissions = Submission::whereHas('assignment.course', function($query) use ($instructorId) {
            $query->where('instructor_id', $instructorId);
        })->with(['assignment', 'student'])->orderBy('submitted_at', 'desc')->take(5)->get();

        return view('instructor.dashboard', compact('stats', 'recentAssignments', 'recentSubmissions'));
    }

    /**
     * Display a listing of the instructor's assignments.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function assignments(Request $request)
    {
        $instructorId = auth()->id();
        
        $query = Assignment::whereHas('course', function($query) use ($instructorId) {
            $query->where('instructor_id', $instructorId);
        })->with(['course', 'submissions']);
        
        // Apply filters if they exist
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $assignments = $query->orderBy('created_at', 'desc')->paginate(10);
        
        $courses = Course::where('instructor_id', $instructorId)->get();
        
        return view('instructor.assignments.index', compact('assignments', 'courses'));
    }

    /**
     * Show the form for creating a new assignment.
     *
     * @return \Illuminate\View\View
     */
    public function createAssignment()
    {
        $courses = Course::where('instructor_id', auth()->id())->get();
        return view('instructor.assignments.create', compact('courses'));
    }

    /**
     * Store a newly created assignment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeAssignment(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'course_id' => 'required|exists:courses,id',
            'due_date' => 'required|date|after:now',
            'max_score' => 'required|integer|min:1',
            'instructions' => 'nullable|string',
            'allow_late_submission' => 'nullable|boolean',
            'late_penalty' => 'nullable|integer|min:0|max:100',
        ]);

        // Verify the course belongs to the instructor
        $course = Course::findOrFail($validated['course_id']);
        if ($course->instructor_id !== auth()->id()) {
            return redirect()->back()->with('error', 'You do not have permission to create assignments for this course.');
        }

        // Set default values for checkboxes
        $validated['allow_late_submission'] = $request->has('allow_late_submission');
        $validated['late_penalty'] = $validated['late_penalty'] ?? 0;
        $validated['status'] = 'active';

        Assignment::create($validated);

        return redirect()->route('instructor.assignments')->with('success', 'Assignment created successfully.');
    }

    /**
     * Display the specified assignment.
     *
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\View\View
     */
    public function showAssignment(Assignment $assignment)
    {
        // Verify the assignment belongs to the instructor
        if ($assignment->course->instructor_id !== auth()->id()) {
            return redirect()->route('instructor.assignments')->with('error', 'You do not have permission to view this assignment.');
        }

        $assignment->load(['course', 'submissions.student']);
        
        return view('instructor.assignments.show', compact('assignment'));
    }

    /**
     * Display a listing of submissions for the instructor.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function submissions(Request $request)
    {
        $instructorId = auth()->id();
        
        $query = Submission::whereHas('assignment.course', function($query) use ($instructorId) {
            $query->where('instructor_id', $instructorId);
        })->with(['assignment.course', 'student']);
        
        // Apply filters if they exist
        if ($request->filled('course_id')) {
            $query->whereHas('assignment', function($q) use ($request) {
                $q->where('course_id', $request->course_id);
            });
        }
        
        if ($request->filled('assignment_id')) {
            $query->where('assignment_id', $request->assignment_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $submissions = $query->orderBy('submitted_at', 'desc')->paginate(10);
        
        $courses = Course::where('instructor_id', $instructorId)->get();
        
        return view('instructor.submissions.index', compact('submissions', 'courses'));
    }

    /**
     * Display the specified submission.
     *
     * @param  \App\Models\Submission  $submission
     * @return \Illuminate\View\View
     */
    public function showSubmission(Submission $submission)
    {
        // Verify the submission belongs to the instructor's course
        if ($submission->assignment->course->instructor_id !== auth()->id()) {
            return redirect()->route('instructor.submissions')->with('error', 'You do not have permission to view this submission.');
        }

        $submission->load(['assignment.course', 'student']);
        
        return view('instructor.submissions.show', compact('submission'));
    }

    /**
     * Grade a submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Submission  $submission
     * @return \Illuminate\Http\RedirectResponse
     */
    public function gradeSubmission(Request $request, Submission $submission)
    {
        // Verify the submission belongs to the instructor's course
        if ($submission->assignment->course->instructor_id !== auth()->id()) {
            return redirect()->route('instructor.submissions')->with('error', 'You do not have permission to grade this submission.');
        }

        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:' . $submission->assignment->max_score,
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'],
            'status' => 'graded',
            'graded_at' => now(),
        ]);

        return redirect()->route('instructor.submissions.show', $submission)->with('success', 'Submission graded successfully.');
    }

    /**
     * Display reports for the instructor.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function reports(Request $request)
    {
        $instructorId = auth()->id();
        
        // Get courses for the instructor
        $courses = Course::where('instructor_id', $instructorId)->get();
        
        // Get report data
        $stats = [
            'totalCourses' => $courses->count(),
            'totalAssignments' => Assignment::whereHas('course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->count(),
            'totalStudents' => Enrollment::whereHas('course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->distinct('student_id')->count('student_id'),
            'totalSubmissions' => Submission::whereHas('assignment.course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->count(),
            'gradedSubmissions' => Submission::whereHas('assignment.course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->where('status', 'graded')->count(),
            'pendingSubmissions' => Submission::whereHas('assignment.course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->where('status', 'submitted')->count(),
            'averageGrade' => Submission::whereHas('assignment.course', function($query) use ($instructorId) {
                $query->where('instructor_id', $instructorId);
            })->whereNotNull('score')->avg('score') ?? 0,
        ];

        // Course reports
        $courseReports = $courses->map(function ($course) {
            $assignments = Assignment::where('course_id', $course->id)->count();
            $submissions = Submission::whereHas('assignment', function($query) use ($course) {
                $query->where('course_id', $course->id);
            })->count();
            $students = Enrollment::where('course_id', $course->id)->count();
            $averageGrade = Submission::whereHas('assignment', function($query) use ($course) {
                $query->where('course_id', $course->id);
            })->whereNotNull('score')->avg('score') ?? 0;
            
            return [
                'id' => $course->id,
                'code' => $course->code,
                'name' => $course->name,
                'assignments' => $assignments,
                'submissions' => $submissions,
                'students' => $students,
                'averageGrade' => round($averageGrade, 2),
                'completionRate' => $assignments > 0 && $students > 0 ? round(($submissions / ($assignments * $students)) * 100, 2) : 0,
            ];
        });

        return view('instructor.reports', compact('stats', 'courseReports'));
    }

    /**
     * Display a listing of the instructor's courses.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function courses(Request $request)
    {
    $instructorId = auth()->id();
    
    // Get courses for this instructor
    $courses = Course::where('instructor_id', $instructorId)
        ->withCount(['students', 'assignments'])
        ->with(['assignments' => function($query) {
            $query->orderBy('due_date', 'asc')->take(3);
        }])
        ->orderBy('created_at', 'desc')
        ->get();
    
    // Get course statistics
    $stats = [
        'totalCourses' => $courses->count(),
        'totalStudents' => $courses->sum('students_count'),
        'totalAssignments' => $courses->sum('assignments_count'),
        'activeCourses' => $courses->where('status', 'active')->count(),
    ];
    
    return view('instructor.courses', compact('courses', 'stats'));
}
}