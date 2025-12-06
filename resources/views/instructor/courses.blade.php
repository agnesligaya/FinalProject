@extends('layouts.app')

@section('title', 'My Courses')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h2>My Courses</h2>
        <div class="header-actions">
            <a href="{{ route('instructor.dashboard') }}" class="btn btn-outline">Back to Dashboard</a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $stats['totalCourses'] }}</h3>
                <p>Total Courses</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $stats['totalStudents'] }}</h3>
                <p>Total Students</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $stats['totalAssignments'] }}</h3>
                <p>Total Assignments</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $stats['activeCourses'] }}</h3>
                <p>Active Courses</p>
            </div>
        </div>
    </div>

    <!-- Courses List -->
    <div class="card">
        <div class="card-header">
            <h3>Course List</h3>
        </div>
        <div class="card-content">
            @if($courses->count() > 0)
                <div class="course-grid">
                    @foreach($courses as $course)
                        <div class="course-card">
                            <div class="course-header">
                                <h4>{{ $course->code }}</h4>
                                <span class="status {{ $course->status }}">{{ ucfirst($course->status) }}</span>
                            </div>
                            <div class="course-body">
                                <h5>{{ $course->name }}</h5>
                                <p>{{ $course->description }}</p>
                                
                                <div class="course-stats">
                                    <div class="stat">
                                        <i class="fas fa-user-graduate"></i>
                                        <span>{{ $course->students_count }} Students</span>
                                    </div>
                                    <div class="stat">
                                        <i class="fas fa-tasks"></i>
                                        <span>{{ $course->assignments_count }} Assignments</span>
                                    </div>
                                </div>
                                
                                @if($course->assignments->count() > 0)
                                    <div class="upcoming-assignments">
                                        <h6>Upcoming Assignments</h6>
                                        <ul>
                                            @foreach($course->assignments as $assignment)
                                                <li>
                                                    <span class="assignment-title">{{ $assignment->title }}</span>
                                                    <span class="due-date">{{ $assignment->due_date->format('M d, Y') }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                            <div class="course-footer">
                                <a href="{{ route('instructor.course.show', $course->id) }}" class="btn btn-primary">View Course</a>
                                <a href="{{ route('instructor.assignments.create', ['course_id' => $course->id]) }}" class="btn btn-outline">Add Assignment</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="no-courses">You don't have any courses assigned to you yet.</p>
            @endif
        </div>
    </div>
</div>

<style>
    /* Dashboard Container */
    .dashboard-container {
        width: 100%;
        max-width: 100%;
        padding: 1rem;
        margin: 0 auto;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .page-header h2 {
        font-size: 1.4rem;
        color: #000000;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding-left: 1.2rem;
        position: relative;
    }

    .page-header h2::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 70%;
        background-color: #3b82f6;
        border-radius: 3px;
    }

    .header-actions {
        display: flex;
        gap: 0.5rem;
    }

    /* Stats Cards */
    .stats-container {
        display: flex;
        width: 100%;
        gap: 0.5rem;
        margin-bottom: 1rem;
        padding: 0.5rem;
        background: #f0f7ff;
        border-radius: 8px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .stat-card {
        background: #dbeafe;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.15);
        transition: transform 0.2s ease;
        flex: 1;
    }

    .stat-card:hover {
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        background-color: #3b82f6;
        flex-shrink: 0;
    }

    .stat-icon i {
        font-size: 1rem;
    }

    .stat-info {
        flex: 1;
        min-width: 0;
    }

    .stat-info h3 {
        font-size: 1.1rem;
        margin-bottom: 0;
        color: #1e40af;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .stat-info p {
        color: #1e3a8a;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Buttons */
    .btn {
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 2px solid #3b82f6;
    }

    .btn-primary {
        background-color: #3b82f6;
        color: #ffffff;
    }

    .btn-primary:hover {
        background-color: #2563eb;
        color: #ffffff;
    }

    .btn-outline {
        background-color: transparent;
        color: #3b82f6;
    }

    .btn-outline:hover {
        background-color: #eff6ff;
        color: #2563eb;
    }

    /* Cards */
    .card {
        background-color: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease;
        margin-bottom: 1rem;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.8rem 1rem;
        border-bottom: 1px solid #E5E7EB;
        background-color: #FFFFFF;
    }

    .card-header h3 {
        font-size: 0.9rem;
        color: #000000;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .card-content {
        padding: 0.8rem;
    }

    /* Course Grid */
    .course-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1rem;
    }

    /* Course Cards */
    .course-card {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
    }

    .course-card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .course-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.8rem;
        background: #f3f4f6;
        border-bottom: 1px solid #e5e7eb;
    }

    .course-header h4 {
        font-size: 1rem;
        margin: 0;
        color: #333;
    }

    .course-body {
        padding: 1rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .course-body h5 {
        font-size: 0.9rem;
        margin: 0 0 0.5rem 0;
        color: #333;
    }

    .course-body p {
        font-size: 0.8rem;
        color: #666;
        margin: 0 0 1rem 0;
        flex: 1;
    }

    .course-stats {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .course-stats .stat {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.75rem;
        color: #666;
    }

    .course-stats .stat i {
        color: #3b82f6;
    }

    .upcoming-assignments {
        margin-top: auto;
    }

    .upcoming-assignments h6 {
        font-size: 0.8rem;
        margin: 0 0 0.5rem 0;
        color: #333;
    }

    .upcoming-assignments ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .upcoming-assignments li {
        display: flex;
        justify-content: space-between;
        padding: 0.3rem 0;
        font-size: 0.75rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .upcoming-assignments li:last-child {
        border-bottom: none;
    }

    .assignment-title {
        color: #333;
        font-weight: 500;
    }

    .due-date {
        color: #3b82f6;
        font-weight: 500;
    }

    .course-footer {
        display: flex;
        justify-content: space-between;
        padding: 0.8rem;
        background: #f3f4f6;
        border-top: 1px solid #e5e7eb;
    }

    /* Status Badge */
    .status {
        padding: 0.1rem 0.3rem;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status.active {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .status.inactive {
        background-color: #f3f4f6;
        color: #6b7280;
    }

    .status.completed {
        background-color: #d1fae5;
        color: #065f46;
    }

    .status.archived {
        background-color: #fee2e2;
        color: #991b1b;
    }

    /* No courses message */
    .no-courses {
        text-align: center;
        color: #666;
        font-size: 0.9rem;
        padding: 2rem 0;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 0.5rem;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .page-header h2 {
            font-size: 1.2rem;
            padding-left: 0.8rem;
        }

        .header-actions {
            width: 100%;
        }

        .stats-container {
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0.5rem;
        }

        .stat-card {
            flex: 0 0 calc(50% - 0.25rem);
        }

        .card-content {
            padding: 0.5rem;
        }

        .course-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .stat-card {
            flex: 0 0 100%;
        }
    }
</style>
@endsection