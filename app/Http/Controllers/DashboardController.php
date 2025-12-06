<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function studentDashboard()
    {
        // Check if user is authenticated and is a student
        if (!Auth::check() || !Auth::user()->isStudent()) {
            return redirect()->route('home');
        }
        
        return redirect()->route('student.dashboard');
    }

    /**
     * Display the instructor dashboard.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function instructorDashboard()
    {
        // Check if user is authenticated and is an instructor
        if (!Auth::check() || !Auth::user()->isInstructor()) {
            return redirect()->route('home');
        }
        
        return redirect()->route('instructor.dashboard');
    }
}