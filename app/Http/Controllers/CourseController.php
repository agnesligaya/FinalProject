<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Models\Assignment;
use App\Models\Enrollment;

class CourseController extends Controller
{
    /**
     * Display a listing of the courses.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            $courses = Course::with('instructor', 'students')->orderBy('created_at', 'desc')->paginate(10);
        } elseif ($user->isInstructor()) {
            $courses = Course::with('instructor', 'students')
                ->where('instructor_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            $courses = $user->enrolledCourses()->with('instructor')->orderBy('created_at', 'desc')->paginate(10);
        }

        return view('courses.index', compact('courses'));
    }

    /**
     * Display the specified course.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\View\View
     */
    public function show(Course $course)
    {
        $user = auth()->user();
        
        // Check if user has access to this course
        if (!$user->isAdmin() && !$user->isInstructor() && !$user->enrolledCourses()->where('course_id', $course->id)->exists()) {
            abort(403, 'Unauthorized access to this course.');
        }

        $assignments = $course->assignments()->withCount('submissions')->orderBy('due_date', 'desc')->get();
        
        $stats = [
            'totalAssignments' => $assignments->count(),
            'activeAssignments' => $assignments->where('status', 'active')->count(),
            'overdueAssignments' => $assignments->where('status', 'overdue')->count(),
            'totalSubmissions' => $course->submissions()->count(),
            'gradedSubmissions' => $course->submissions()->whereNotNull('score')->count(),
        ];

        return view('courses.show', compact('course', 'assignments', 'stats'));
    }

    /**
     * Show the form for creating a new course.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $this->authorize('create', Course::class);
        
        $instructors = User::instructors()->active()->get();
        return view('courses.create', compact('instructors'));
    }

    /**
     * Store a newly created course in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $this->authorize('create', Course::class);

        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor_id' => 'required|exists:users,id',
        ]);

        $validated['status'] = 'active';

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    /**
     * Show the form for editing the specified course.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\View\View
     */
    public function edit(Course $course)
    {
        $this->authorize('update', $course);
        
        $instructors = User::instructors()->active()->get();
        return view('courses.edit', compact('course', 'instructors'));
    }

    /**
     * Update the specified course in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses,code,' . $course->id,
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor_id' => 'required|exists:users,id',
            'status' => 'required|in:active,inactive,archived',
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified course from storage.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    /**
     * Enroll a student in the course.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\RedirectResponse
     */
    public function enrollStudent(Request $request, Course $course)
    {
        $this->authorize('enrollStudent', $course);

        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
        ]);

        // Check if student is already enrolled
        if ($course->students()->where('user_id', $validated['student_id'])->exists()) {
            return back()->with('error', 'Student is already enrolled in this course.');
        }

        Enrollment::create([
            'student_id' => $validated['student_id'],
            'course_id' => $course->id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        return back()->with('success', 'Student enrolled successfully.');
    }

    /**
     * Remove a student from the course.
     *
     * @param  \App\Models\Course  $course
     * @param  \App\Models\User  $student
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeStudent(Course $course, User $student)
    {
        $this->authorize('removeStudent', $course);

        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('student_id', $student->id)
            ->first();

        if ($enrollment) {
            $enrollment->delete();
            return back()->with('success', 'Student removed from course successfully.');
        }

        return back()->with('error', 'Student not found in this course.');
    }
}