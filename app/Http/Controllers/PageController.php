<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PageController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return view('welcome');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Get dashboard data based on user role
        if ($user->isInstructor()) {
            $stats = [
                'activeAssignments' => Assignment::whereHas('course', function ($query) use ($user) {
                    $query->where('instructor_id', $user->id);
                })->where('status', 'active')->count(),
                'submissionsToGrade' => Submission::whereHas('assignment.course', function ($query) use ($user) {
                    $query->where('instructor_id', $user->id);
                })->whereNull('score')->count(),
                'courses' => Course::where('instructor_id', $user->id)->count(),
                'totalStudents' => User::where('role', 'student')->count(),
            ];

            $recentSubmissions = Submission::whereHas('assignment.course', function ($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })->with('assignment', 'student')->orderBy('created_at', 'desc')->take(5)->get();

            $courses = Course::where('instructor_id', $user->id)
                ->withCount('students', 'assignments')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            return view('home', compact('user', 'stats', 'recentSubmissions', 'courses'));
        }

        // Student dashboard
        $stats = [
            'pending' => Assignment::whereHas('course.students', function ($query) use ($user) {
                $query->where('student_id', $user->id); // Changed from user_id to student_id
            })->where('status', 'active')->where('due_date', '>=', now())->count(),
            'submitted' => Submission::where('student_id', $user->id)->where('status', 'submitted')->count(),
            'graded' => Submission::where('student_id', $user->id)->where('status', 'graded')->count(),
            'overdue' => Assignment::whereHas('course.students', function ($query) use ($user) {
                $query->where('student_id', $user->id); // Changed from user_id to student_id
            })->where('status', 'active')->where('due_date', '<', now())->count(),
        ];

        $upcomingAssignments = Assignment::whereHas('course.students', function ($query) use ($user) {
            $query->where('student_id', $user->id); // Changed from user_id to student_id
        })->where('status', 'active')->where('due_date', '>=', now())
            ->with('course')
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        $recentSubmissions = Submission::where('student_id', $user->id)
            ->with('assignment')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('home', compact('user', 'stats', 'upcomingAssignments', 'recentSubmissions'));
    }
}