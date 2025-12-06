<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display the student dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get enrolled courses
        $enrolledCourses = $user->enrolledCourses()->withCount('assignments')->get();
        
        // Get upcoming assignments
        $upcomingAssignments = Assignment::whereHas('course.students', function ($query) use ($user) {
            $query->where('student_id', $user->id);
        })->where('status', 'active')->where('due_date', '>=', now())
            ->with('course')
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();
        
        // Get recent submissions
        $recentSubmissions = Submission::where('student_id', $user->id)
            ->with('assignment')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Calculate stats
        $stats = [
            'pending' => Assignment::whereHas('course.students', function ($query) use ($user) {
                $query->where('student_id', $user->id);
            })->where('status', 'active')->where('due_date', '>=', now())->count(),
            'submitted' => Submission::where('student_id', $user->id)->where('status', 'submitted')->count(),
            'graded' => Submission::where('student_id', $user->id)->where('status', 'graded')->count(),
            'overdue' => Assignment::whereHas('course.students', function ($query) use ($user) {
                $query->where('student_id', $user->id);
            })->where('status', 'active')->where('due_date', '<', now())->count(),
        ];
        
        return view('student.dashboard', compact('user', 'enrolledCourses', 'upcomingAssignments', 'recentSubmissions', 'stats'));
    }
    
    /**
     * Display a listing of available courses.
     */
    public function courses()
    {
        $user = Auth::user();
        
        // Get courses the student is not enrolled in
        $availableCourses = Course::whereDoesntHave('students', function ($query) use ($user) {
            $query->where('student_id', $user->id);
        })->with('instructor')->get();
        
        // Get enrolled courses
        $enrolledCourses = $user->enrolledCourses()->with('instructor')->get();
        
        return view('student.courses', compact('availableCourses', 'enrolledCourses'));
    }
    
    /**
     * Enroll in a course.
     */
    public function enroll(Course $course)
    {
        $user = Auth::user();
        
        // Check if already enrolled
        if ($course->students()->where('student_id', $user->id)->exists()) {
            return back()->with('error', 'You are already enrolled in this course.');
        }
        
        // Enroll the student
        $course->students()->attach($user->id, [
            'status' => 'active',
            'enrolled_at' => now(),
        ]);
        
        return back()->with('success', 'You have successfully enrolled in the course.');
    }
    
    /**
     * Unenroll from a course.
     */
    public function unenroll(Course $course)
    {
        $user = Auth::user();
        
        // Check if enrolled
        if (!$course->students()->where('student_id', $user->id)->exists()) {
            return back()->with('error', 'You are not enrolled in this course.');
        }
        
        // Check if there are any submitted assignments
        $hasSubmissions = Submission::where('student_id', $user->id)
            ->whereHas('assignment', function($query) use ($course) {
                $query->where('course_id', $course->id);
            })->exists();
        
        if ($hasSubmissions) {
            return back()->with('error', 'You cannot unenroll from a course with submitted assignments.');
        }
        
        // Unenroll the student
        $course->students()->detach($user->id);
        
        return back()->with('success', 'You have successfully unenrolled from the course.');
    }
    
    /**
     * Display the specified course.
     */
    public function showCourse(Course $course)
    {
        $user = Auth::user();
        
        // Check if enrolled
        if (!$course->students()->where('student_id', $user->id)->exists()) {
            return redirect()->route('student.courses')->with('error', 'You are not enrolled in this course.');
        }
        
        // Get assignments for this course
        $assignments = $course->assignments()->withCount('submissions')->get();
        
        // Get student's submissions for this course
        $submissions = Submission::where('student_id', $user->id)
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');
        
        return view('student.course', compact('course', 'assignments', 'submissions'));
    }
    
    /**
     * Display the specified assignment.
     */
    public function showAssignment(Course $course, Assignment $assignment)
    {
        $user = Auth::user();
        
        // Check if enrolled in the course
        if (!$course->students()->where('student_id', $user->id)->exists()) {
            return redirect()->route('student.courses')->with('error', 'You are not enrolled in this course.');
        }
        
        // Get student's submission for this assignment
        $submission = Submission::where('student_id', $user->id)
            ->where('assignment_id', $assignment->id)
            ->first();
        
        return view('student.assignment', compact('course', 'assignment', 'submission'));
    }
    
    /**
     * Submit an assignment.
     */
    public function submitAssignment(Request $request, Course $course, Assignment $assignment)
    {
        $user = Auth::user();
        
        // Check if enrolled in the course
        if (!$course->students()->where('student_id', $user->id)->exists()) {
            return back()->with('error', 'You are not enrolled in this course.');
        }
        
        // Check if assignment is still accepting submissions
        if ($assignment->due_date < now() && $assignment->status !== 'extended') {
            return back()->with('error', 'The submission deadline has passed.');
        }
        
        // Validate the request
        $request->validate([
            'content' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240', // 10MB max
        ]);
        
        // Check if already submitted
        $existingSubmission = Submission::where('student_id', $user->id)
            ->where('assignment_id', $assignment->id)
            ->first();
        
        if ($existingSubmission) {
            // Update existing submission
            $existingSubmission->update([
                'content' => $request->content,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);
            
            // Handle file upload if present
            if ($request->hasFile('file')) {
                $path = $request->file('file')->store('submissions', 'public');
                $existingSubmission->file_path = $path;
                $existingSubmission->save();
            }
            
            return back()->with('success', 'Your assignment has been updated.');
        } else {
            // Create new submission
            $submission = new Submission([
                'content' => $request->content,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);
            
            // Handle file upload if present
            if ($request->hasFile('file')) {
                $path = $request->file('file')->store('submissions', 'public');
                $submission->file_path = $path;
            }
            
            $submission->student_id = $user->id;
            $submission->assignment_id = $assignment->id;
            $submission->save();
            
            return back()->with('success', 'Your assignment has been submitted.');
        }
    }
    
    /**
     * Display the student's submissions.
     */
    public function submissions()
    {
        $user = Auth::user();
        
        $submissions = Submission::where('student_id', $user->id)
            ->with('assignment.course')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('student.submissions', compact('submissions'));
    }
    
    /**
     * Display the specified submission.
     */
    public function showSubmission(Submission $submission)
    {
        $user = Auth::user();
        
        // Check if the submission belongs to the student
        if ($submission->student_id != $user->id) {
            return redirect()->route('student.submissions')->with('error', 'You are not authorized to view this submission.');
        }
        
        return view('student.submission', compact('submission'));
    }

    /**
     * Display all assignments for the student.
     */
    public function assignments()
    {
        $user = Auth::user();
        
        // Get all assignments for courses the student is enrolled in
        $allAssignments = Assignment::whereHas('course.students', function ($query) use ($user) {
            $query->where('student_id', $user->id);
        })->with('course')
        ->orderBy('due_date', 'asc')
        ->get();
        
        // Get student's submissions
        $submissions = Submission::where('student_id', $user->id)
        ->get()
        ->keyBy('assignment_id');
        
        // Group assignments by status
        $upcomingAssignments = $allAssignments->filter(function ($assignment) {
            return $assignment->due_date >= now() && $assignment->status === 'active';
        });
        
        $pendingAssignments = $allAssignments->filter(function ($assignment) use ($submissions) {
            return $assignment->due_date >= now() && 
                   $assignment->status === 'active' && 
                   !$submissions->has($assignment->id);
        });
        
        $submittedAssignments = $allAssignments->filter(function ($assignment) use ($submissions) {
            return $submissions->has($assignment->id) && 
                   $submissions->get($assignment->id)->status === 'submitted';
        });
        
        $gradedAssignments = $allAssignments->filter(function ($assignment) use ($submissions) {
            return $submissions->has($assignment->id) && 
                   $submissions->get($assignment->id)->status === 'graded';
        });
        
        $overdueAssignments = $allAssignments->filter(function ($assignment) {
            return $assignment->due_date < now() && 
                   $assignment->status === 'active';
        });
        
        return view('student.assignments', compact(
            'allAssignments', 
            'submissions', 
            'upcomingAssignments',
            'pendingAssignments',
            'submittedAssignments',
            'gradedAssignments',
            'overdueAssignments'
        ));
    }
}