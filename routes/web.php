<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController; 

// Home Page (Welcome page) - This is the first page users see
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Admin Panel Link Route - Handles the admin panel link from welcome page
Route::get('/admin-panel', function () {
    if (!auth()->check()) {
        // Store intended URL for after login
        session()->put('url.intended', route('admin.dashboard'));
        return redirect()->route('login');
    }
    
    if (auth()->user()->role !== 'admin') {
        return redirect()->route('home')->with('error', 'You do not have permission to access the admin panel.');
    }
    
    return redirect()->route('admin.dashboard');
})->name('admin.panel');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');

// Dashboard redirect based on role
Route::get('/dashboard', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'instructor') {
        return redirect()->route('instructor.dashboard');
    } else {
        return redirect()->route('student.dashboard');
    }
})->middleware('auth')->name('dashboard');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->dashboard();
    })->name('dashboard');
    
    Route::get('users', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->users();
    })->name('users');
    
    Route::post('users', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->storeUser(request());
    })->name('users.store');
    
    Route::put('users/{user}', function ($user) {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->updateUser(request(), $user);
    })->name('users.update');
    
    Route::delete('users/{user}', function ($user) {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->destroyUser($user);
    })->name('users.destroy');
    
    Route::get('courses', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->courses();
    })->name('courses');
    
    Route::post('courses', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->storeCourse(request());
    })->name('courses.store');
    
    Route::put('courses/{course}', function ($course) {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->updateCourse(request(), $course);
    })->name('courses.update');
    
    Route::delete('courses/{course}', function ($course) {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->destroyCourse($course);
    })->name('courses.destroy');
    
    Route::get('assignments', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->assignments();
    })->name('assignments');
    
    Route::post('assignments', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->storeAssignment(request());
    })->name('assignments.store');
    
    Route::put('assignments/{assignment}', function ($assignment) {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->updateAssignment(request(), $assignment);
    })->name('assignments.update');
    
    Route::delete('assignments/{assignment}', function ($assignment) {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->destroyAssignment($assignment);
    })->name('assignments.destroy');
    
    Route::get('reports', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->reports();
    })->name('reports');
    
    Route::get('settings', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->settings();
    })->name('settings');
    
    Route::put('settings', function () {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(AdminController::class)->updateSettings(request());
    })->name('settings.update');
});

// Student Routes
Route::prefix('student')->name('student.')->middleware(['auth'])->group(function () {
    Route::get('dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('courses', [StudentController::class, 'courses'])->name('courses');
    Route::post('courses/{course}/enroll', [StudentController::class, 'enroll'])->name('enroll');
    Route::get('courses/{course}', [StudentController::class, 'showCourse'])->name('course.show');
    Route::get('courses/{course}/assignments/{assignment}', [StudentController::class, 'showAssignment'])->name('assignment.show');
    Route::post('courses/{course}/assignments/{assignment}/submit', [StudentController::class, 'submitAssignment'])->name('assignment.submit');
    Route::get('submissions', [StudentController::class, 'submissions'])->name('submissions');
    Route::get('submissions/{submission}', [StudentController::class, 'showSubmission'])->name('submission.show');
    Route::get('assignments', [StudentController::class, 'assignments'])->name('assignments');
});

// Instructor Routes
Route::prefix('instructor')->name('instructor.')->middleware(['auth'])->group(function () {
    Route::get('dashboard', [InstructorController::class, 'dashboard'])->name('dashboard');
    Route::get('courses', [InstructorController::class, 'courses'])->name('courses');
    Route::get('courses/{course}', [InstructorController::class, 'showCourse'])->name('course.show');
    
    // Assignment routes
    Route::get('assignments', [InstructorController::class, 'assignments'])->name('assignments');
    Route::get('assignments/create', [InstructorController::class, 'createAssignment'])->name('assignments.create');
    Route::post('assignments', [InstructorController::class, 'storeAssignment'])->name('assignments.store');
    Route::get('assignments/{assignment}', [InstructorController::class, 'showAssignment'])->name('assignments.show');
    
    // Submission routes
    Route::get('submissions', [InstructorController::class, 'submissions'])->name('submissions');
    Route::get('submissions/{submission}', [InstructorController::class, 'showSubmission'])->name('submissions.show');
    Route::post('submissions/{submission}/grade', [InstructorController::class, 'gradeSubmission'])->name('submissions.grade');
    
    // Reports route
    Route::get('reports', [InstructorController::class, 'reports'])->name('reports');
});

// Course Routes
Route::middleware('auth')->group(function () {
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    
    // Course management (instructors and admins)
    Route::get('courses/create', function () {
        if (!auth()->user()->isInstructor() && !auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(CourseController::class)->create();
    })->name('courses.create');
    
    Route::post('courses', function () {
        if (!auth()->user()->isInstructor() && !auth()->user()->isAdmin()) {
            return redirect()->route('home');
        }
        return app(CourseController::class)->store(request());
    })->name('courses.store');
    
    Route::get('courses/{course}/materials', [MaterialController::class, 'index'])->name('materials.index');
    Route::get('courses/{course}/materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');
});

// Assignment Routes 
Route::middleware('auth')->group(function () {
    Route::get('courses/{course}/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    
    // Assignment submission (students)
    Route::post('courses/{course}/assignments/{assignment}/submit', function () {
        if (!auth()->user()->isStudent()) {
            return redirect()->route('home');
        }
        return app(AssignmentController::class)->submit(request());
    })->name('assignments.submit');
});