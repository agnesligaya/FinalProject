@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h2>My Courses</h2>
    </div>

    <!-- Enrolled Courses -->
    <div class="card">
        <div class="card-header">
            <h3>Enrolled Courses</h3>
        </div>
        <div class="card-content">
            @if($enrolledCourses->count() > 0)
                <div class="course-grid">
                    @foreach($enrolledCourses as $course)
                        <div class="course-card">
                            <div class="course-info">
                                <h4>{{ $course->code }}</h4>
                                <p>{{ $course->name }}</p>
                                <p class="instructor-name"><strong>Instructor:</strong> {{ $course->instructor->name }}</p>
                            </div>
                            <div class="course-meta">
                                <span class="assignment-count">{{ $course->assignments_count }} Assignments</span>
                                <div class="button-group">
                                    <a href="{{ route('student.course.show', $course) }}" class="btn btn-small btn-primary">View Course</a>
                                    <form action="{{ route('student.courses.unenroll', $course) }}" method="POST" onsubmit="return confirm('Are you sure you want to unenroll from this course?');">
                                        @csrf
                                        <button type="submit" class="btn btn-small btn-danger">Unenroll</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="no-courses">You are not enrolled in any courses yet.</p>
            @endif
        </div>
    </div>

    <!-- Available Courses -->
    <div class="card">
        <div class="card-header">
            <h3>Available Courses</h3>
        </div>
        <div class="card-content">
            @if($availableCourses->count() > 0)
                <div class="course-grid">
                    @foreach($availableCourses as $course)
                        <div class="course-card">
                            <div class="course-info">
                                <h4>{{ $course->code }}</h4>
                                <p>{{ $course->name }}</p>
                                <p class="instructor-name"><strong>Instructor:</strong> {{ $course->instructor->name }}</p>
                            </div>
                            <div class="course-meta">
                                <span class="assignment-count">{{ $course->assignments_count }} Assignments</span>
                                <form action="{{ route('student.enroll', $course) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-small btn-primary">Enroll</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="no-courses">No available courses at the moment.</p>
            @endif
        </div>
    </div>
</div>

<style>
    /* Container sizing to match dashboard */
    .dashboard-container {
        width: 100%;
        max-width: 1800px;
        padding: 2rem;
        margin: 0 auto;
    }

    /* Page header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .page-header h2 {
        font-size: 1.8rem;
        color: #000000;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding-left: 1.5rem;
        position: relative;
    }

    .page-header h2::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 5px;
        height: 70%;
        background-color: #3b82f6;
        border-radius: 3px;
    }

    /* Cards */
    .card {
        background-color: #FFFFFF;
        border: 2px solid #E5E7EB;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        border-bottom: 2px solid #E5E7EB;
        background-color: #FFFFFF;
    }

    .card-header h3 {
        font-size: 1.1rem;
        color: #000000;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .card-content {
        padding: 1.5rem;
    }

    /* Course grid */
    .course-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    /* Course cards */
    .course-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 1.2rem;
        background: #f9fafb;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        height: 100%;
    }

    .course-card:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .course-info {
        flex: 1;
        margin-bottom: 1rem;
    }

    .course-info h4 {
        font-size: 0.95rem;
        margin-bottom: 0.3rem;
        color: #333;
        font-weight: 600;
    }

    .course-info p {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 0.2rem;
    }

    .instructor-name {
        font-size: 0.8rem;
        color: #666;
    }

    .course-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .button-group {
        display: flex;
        gap: 0.5rem;
    }

    .assignment-count {
        font-size: 0.8rem;
        color: #666;
        background: #f0f7ff;
        padding: 0.3rem 0.6rem;
        border-radius: 20px;
        border: 1px solid #dbeafe;
    }

    /* Buttons */
    .btn {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 2px solid #3b82f6;
        cursor: pointer;
    }

    .btn-primary {
        background-color: #3b82f6;
        color: #ffffff;
    }

    .btn-primary:hover {
        background-color: #2563eb;
        color: #ffffff;
    }

    .btn-danger {
        background-color: #ef4444;
        color: #ffffff;
        border-color: #ef4444;
    }

    .btn-danger:hover {
        background-color: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    .btn-small {
        padding: 0.3rem 0.6rem;
        font-size: 0.75rem;
    }

    /* No courses message */
    .no-courses {
        text-align: center;
        color: #666;
        font-size: 0.9rem;
        padding: 2rem 0;
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .dashboard-container {
            padding: 1.5rem;
        }

        .page-header h2 {
            font-size: 1.6rem;
        }

        .course-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.2rem;
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
        }

        .page-header {
            margin-bottom: 1rem;
        }

        .page-header h2 {
            font-size: 1.4rem;
            padding-left: 1rem;
        }

        .card-header {
            padding: 0.8rem 1rem;
        }

        .card-header h3 {
            font-size: 1rem;
        }

        .card-content {
            padding: 1rem;
        }

        .course-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .course-card {
            padding: 1rem;
        }

        .course-info h4 {
            font-size: 0.9rem;
        }

        .course-info p {
            font-size: 0.8rem;
        }

        .instructor-name {
            font-size: 0.75rem;
        }

        .assignment-count {
            font-size: 0.75rem;
        }

        .btn {
            font-size: 0.75rem;
        }

        .no-courses {
            font-size: 0.85rem;
        }
    }
</style>
@endsection