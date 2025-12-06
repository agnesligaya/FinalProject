<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Enrollment;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        // Get system statistics
        $stats = [
            'totalUsers' => User::count(),
            'totalStudents' => User::where('role', 'student')->count(),
            'totalInstructors' => User::where('role', 'instructor')->count(),
            'totalCourses' => Course::count(),
            'totalAssignments' => Assignment::count(),
            'totalSubmissions' => Submission::count(),
            'recentUsers' => User::orderBy('created_at', 'desc')->take(5)->get(),
            'recentCourses' => Course::with('instructor')->orderBy('created_at', 'desc')->take(5)->get(),
            'recentAssignments' => Assignment::with('course')->orderBy('created_at', 'desc')->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Display the users management page.
     *
     * @return \Illuminate\View\View
     */
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users', compact('users'));
    }

    /**
     * Store a new user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|in:student,instructor,admin',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $validated['password'] = bcrypt('password123'); // Default password

        User::create($validated);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    /**
     * Update a user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:student,instructor,admin',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    /**
     * Delete a user.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    /**
     * Display the courses management page.
     *
     * @return \Illuminate\View\View
     */
    public function courses()
    {
        $courses = Course::with('instructor')->orderBy('created_at', 'desc')->paginate(10);
        $instructors = User::where('role', 'instructor')->get();
        return view('admin.courses', compact('courses', 'instructors'));
    }

    /**
     * Store a new course.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor_id' => 'required|exists:users,id',
            'status' => 'required|in:active,inactive,archived',
        ]);

        Course::create($validated);

        return redirect()->route('admin.courses')->with('success', 'Course created successfully.');
    }

    /**
     * Update a course.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateCourse(Request $request, Course $course)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses,code,' . $course->id,
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor_id' => 'required|exists:users,id',
            'status' => 'required|in:active,inactive,archived',
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses')->with('success', 'Course updated successfully.');
    }

    /**
     * Delete a course.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyCourse(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses')->with('success', 'Course deleted successfully.');
    }

    /**
     * Display the assignments management page.
     *
     * @return \Illuminate\View\View
     */
    public function assignments()
    {
        $assignments = Assignment::with('course')->orderBy('created_at', 'desc')->paginate(10);
        $courses = Course::where('status', 'active')->get();
        return view('admin.assignments', compact('assignments', 'courses'));
    }

    /**
     * Store a new assignment.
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
            'due_date' => 'required|date',
            'max_score' => 'required|integer|min:1',
            'status' => 'required|in:active,completed,overdue,draft',
        ]);

        Assignment::create($validated);

        return redirect()->route('admin.assignments')->with('success', 'Assignment created successfully.');
    }

    /**
     * Update an assignment.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateAssignment(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'course_id' => 'required|exists:courses,id',
            'due_date' => 'required|date',
            'max_score' => 'required|integer|min:1',
            'status' => 'required|in:active,completed,overdue,draft',
        ]);

        $assignment->update($validated);

        return redirect()->route('admin.assignments')->with('success', 'Assignment updated successfully.');
    }

    /**
     * Delete an assignment.
     *
     * @param  \App\Models\Assignment  $assignment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyAssignment(Assignment $assignment)
    {
        $assignment->delete();
        return redirect()->route('admin.assignments')->with('success', 'Assignment deleted successfully.');
    }

    /**
     * Display the reports page.
     *
     * @return \Illuminate\View\View
     */
    public function reports()
    {
    // Get report data
    $stats = [
        'totalUsers' => User::count(),
        'totalStudents' => User::where('role', 'student')->count(),
        'totalInstructors' => User::where('role', 'instructor')->count(),
        'totalCourses' => Course::count(),
        'totalAssignments' => Assignment::count(),
        'totalSubmissions' => Submission::count(),
        'averageGrade' => Submission::whereNotNull('score')->avg('score') ?? 0,
        'completionRate' => Assignment::count() > 0 && User::where('role', 'student')->count() > 0 ? 
            (Submission::count() / (Assignment::count() * User::where('role', 'student')->count())) * 100 : 0,
    ];

    $courseReports = Course::withCount(['students', 'assignments', 'submissions'])
        ->withAvg('submissions', 'score')
        ->get()
        ->map(function ($course) {
            $completionRate = $course->assignments_count > 0 && $course->students_count > 0 ?
                ($course->submissions_count / ($course->assignments_count * $course->students_count)) * 100 : 0;
            
            return [
                'id' => $course->id,
                'code' => $course->code,
                'name' => $course->name,
                'students' => $course->students_count,
                'assignments' => $course->assignments_count,
                'submissions' => $course->submissions_count,
                'averageGrade' => round($course->submissions_avg_score ?? 0, 2),
                'completionRate' => round($completionRate, 2),
            ];
        });

            // Fix the user activities query
            $userActivities = User::withCount(['submissions', 'enrolledCourses as courses_count'])
                ->orderBy('last_login', 'desc')
                ->take(10)
                ->get();

            return view('admin.reports', compact('stats', 'courseReports', 'userActivities'));
        }

    /**
     * Display the settings page.
     *
     * @return \Illuminate\View\View
     */
    public function settings()
    {
    // Define default settings
    $defaultSettings = [
        'site_name' => ['value' => 'Assignment Submission System', 'type' => 'string', 'group' => 'general', 'description' => 'Name of the application'],
        'site_description' => ['value' => 'A comprehensive assignment submission and management system for educational institutions.', 'type' => 'string', 'group' => 'general', 'description' => 'Description of the application'],
        'admin_email' => ['value' => 'admin@example.com', 'type' => 'string', 'group' => 'general', 'description' => 'Administrator email address'],
        'max_file_size' => ['value' => 10, 'type' => 'integer', 'group' => 'system', 'description' => 'Maximum file size for uploads in MB'],
        'session_timeout' => ['value' => 120, 'type' => 'integer', 'group' => 'system', 'description' => 'Session timeout in minutes'],
        'allowed_file_types' => ['value' => 'pdf,doc,docx,txt,jpg,jpeg,png', 'type' => 'string', 'group' => 'system', 'description' => 'Comma-separated list of allowed file types'],
        'default_role' => ['value' => 'student', 'type' => 'string', 'group' => 'system', 'description' => 'Default role for new users'],
        'maintenance_mode' => ['value' => false, 'type' => 'boolean', 'group' => 'features', 'description' => 'Enable maintenance mode'],
        'allow_registration' => ['value' => true, 'type' => 'boolean', 'group' => 'features', 'description' => 'Allow user registration'],
        'email_notifications' => ['value' => true, 'type' => 'boolean', 'group' => 'features', 'description' => 'Enable email notifications'],
        'auto_grade' => ['value' => false, 'type' => 'boolean', 'group' => 'features', 'description' => 'Enable AI auto-grading'],
    ];

    // Get settings with defaults
    $settings = [];
    foreach ($defaultSettings as $key => $config) {
        $settings[$key] = Setting::get(
            $key, 
            $config['value'], 
            $config['type'], 
            $config['group'], 
            $config['description']
        );
    }

    return view('admin.settings', compact('settings'));
}

/**
 * Update system settings.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return \Illuminate\Http\RedirectResponse
 */
public function updateSettings(Request $request)
{
    $validated = $request->validate([
        'site_name' => 'required|string|max:255',
        'site_description' => 'required|string',
        'admin_email' => 'required|email',
        'max_file_size' => 'required|integer|min:1|max:100',
        'session_timeout' => 'required|integer|min:5|max:1440',
        'allowed_file_types' => 'required|string',
        'default_role' => 'required|in:student,instructor',
        'maintenance_mode' => 'nullable|boolean',
        'allow_registration' => 'nullable|boolean',
        'email_notifications' => 'nullable|boolean',
        'auto_grade' => 'nullable|boolean',
    ]);

    // Define settings configuration
    $settingsConfig = [
        'site_name' => ['type' => 'string', 'group' => 'general', 'description' => 'Name of the application'],
        'site_description' => ['type' => 'string', 'group' => 'general', 'description' => 'Description of the application'],
        'admin_email' => ['type' => 'string', 'group' => 'general', 'description' => 'Administrator email address'],
        'max_file_size' => ['type' => 'integer', 'group' => 'system', 'description' => 'Maximum file size for uploads in MB'],
        'session_timeout' => ['type' => 'integer', 'group' => 'system', 'description' => 'Session timeout in minutes'],
        'allowed_file_types' => ['type' => 'string', 'group' => 'system', 'description' => 'Comma-separated list of allowed file types'],
        'default_role' => ['type' => 'string', 'group' => 'system', 'description' => 'Default role for new users'],
        'maintenance_mode' => ['type' => 'boolean', 'group' => 'features', 'description' => 'Enable maintenance mode'],
        'allow_registration' => ['type' => 'boolean', 'group' => 'features', 'description' => 'Allow user registration'],
        'email_notifications' => ['type' => 'boolean', 'group' => 'features', 'description' => 'Enable email notifications'],
        'auto_grade' => ['type' => 'boolean', 'group' => 'features', 'description' => 'Enable AI auto-grading'],
    ];

    // Update settings
    foreach ($validated as $key => $value) {
        if (isset($settingsConfig[$key])) {
            $config = $settingsConfig[$key];
            
            // Handle checkbox values
            if ($config['type'] === 'boolean') {
                $value = $request->has($key);
            }
            
            Setting::set($key, $value, $config['type'], $config['group'], $config['description']);
        }
    }

    return redirect()->route('admin.settings')->with('success', 'Settings updated successfully.');
    }

}