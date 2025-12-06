@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div id="student-dashboard" class="tab-content active">
    <div class="dashboard-container">
        <div class="page-header">
            <h2>Student Dashboard</h2>
            <div class="header-actions">
                <a href="{{ route('student.courses') }}" class="btn btn-primary">Browse Courses</a>
            </div>
        </div>

        <!-- Stats Section - Two Columns -->
        <div class="stats-section">
            <!-- Left Column - Stats Cards -->
            <div class="left-column">
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-icon pending">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3>{{ $stats['pending'] }}</h3>
                            <p>Pending</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon submitted">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>{{ $stats['submitted'] }}</h3>
                            <p>Submitted</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon graded">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="stat-info">
                            <h3>{{ $stats['graded'] }}</h3>
                            <p>Graded</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon overdue caution">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-info caution">
                            <h3>{{ $stats['overdue'] }}</h3>
                            <p>Overdue</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Assignments & Submissions -->
            <div class="right-column">
                <!-- Upcoming Assignments -->
                <div class="card">
                    <div class="card-header">
                        <h3>Upcoming Assignments</h3>
                            <a href="{{ route('student.assignments') }}" class="view-all">View All</a>
                    </div>
                    <div class="card-content">
                        @if($upcomingAssignments->count() > 0)
                            <div class="assignment-list">
                                @foreach($upcomingAssignments as $assignment)
                                    <div class="assignment-item">
                                        <div class="assignment-info">
                                            <h4>{{ $assignment->title }}</h4>
                                            <p>{{ $assignment->course->code }}</p>
                                            <span class="due-date">Due: {{ $assignment->due_date->format('M d, Y') }}</span>
                                        </div>
                                        <div class="assignment-status">
                                            @if($assignment->submissions->where('student_id', auth()->id())->count() > 0)
                                                <span class="status submitted">Submitted</span>
                                            @else
                                                <span class="status pending">Pending</span>
                                            @endif
                                            <a href="{{ route('student.assignment.show', [$assignment->course, $assignment]) }}" class="btn btn-small btn-primary">
                                                @if($assignment->submissions->where('student_id', auth()->id())->count() > 0)
                                                    View
                                                @else
                                                    Submit
                                                @endif
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p style="text-align: center; color: #666;">No upcoming assignments.</p>
                        @endif
                    </div>
                </div>

                <!-- Recent Submissions -->
                <div class="card">
                    <div class="card-header">
                        <h3>Recent Submissions</h3>
                        <a href="{{ route('student.submissions') }}" class="view-all">View All</a>
                    </div>
                    <div class="card-content">
                        @if($recentSubmissions->count() > 0)
                            <div class="submission-list">
                                @foreach($recentSubmissions as $submission)
                                    <div class="submission-item">
                                        <div class="submission-info">
                                            <h4>{{ $submission->assignment->title }}</h4>
                                            <p>{{ $submission->assignment->course->code }}</p>
                                            <span class="submit-date">Submitted: {{ $submission->submitted_at->format('M d, Y') }}</span>
                                        </div>
                                        <div class="submission-status">
                                            <span class="status {{ $submission->status }}">{{ ucfirst($submission->status) }}</span>
                                            @if($submission->score !== null)
                                                <span class="grade">{{ $submission->score }}/{{ $submission->assignment->max_score }}</span>
                                            @endif
                                            <a href="{{ route('student.submission.show', $submission) }}" class="btn btn-small btn-outline">View</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p style="text-align: center; color: #666;">No submissions yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- My Courses Section - Full Width -->
        <div class="full-width-section">
            <div class="card">
                <div class="card-header">
                    <h3>My Courses</h3>
                    <a href="{{ route('student.courses') }}" class="view-all">View All</a>
                </div>
                <div class="card-content">
                    @if($enrolledCourses->count() > 0)
                        <div class="course-grid">
                            @foreach($enrolledCourses as $course)
                                <div class="course-card">
                                    <div class="course-info">
                                        <h4>{{ $course->code }}</h4>
                                        <p>{{ $course->name }}</p>
                                    </div>
                                    <div class="course-meta">
                                        <span>{{ $course->assignments_count }} assignments</span>
                                        <a href="{{ route('student.course.show', $course) }}" class="btn btn-small btn-outline">View</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p style="text-align: center; color: #666;">No enrolled courses yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Maximize container width to utilize full screen */
    .dashboard-container {
        width: 100%;
        max-width: 1800px;
        padding: 2rem;
        margin: 0 auto;
    }

    /* Stats section - two columns */
    .stats-section {
        display: flex;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .left-column {
        flex: 1;
    }

    .right-column {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* Full width section for courses */
    .full-width-section {
        width: 100%;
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

    /* Stats container */
    .stats-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.2rem;
        padding: 1.2rem;
        background: #f0f7ff;
        border-radius: 12px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    /* Stat cards */
    .stat-card {
        padding: 1rem;
        background: #dbeafe;
        border: 2px solid #bfdbfe;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.25);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        background-color: #3b82f6;
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
    }

    .stat-icon.caution {
        background-color: #dc2626;
        box-shadow: 0 4px 8px rgba(220, 38, 38, 0.3);
    }

    .stat-icon i {
        font-size: 1.5rem;
    }

    .stat-info h3 {
        font-size: 1.6rem;
        margin-bottom: 0.2rem;
        color: #1e40af;
    }

    .stat-info.caution h3 {
        color: #b91c1c;
    }

    .stat-info p {
        color: #1e3a8a;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Cards */
    .card {
        background-color: #FFFFFF;
        border: 2px solid #E5E7EB;
        border-radius: 12px;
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

    .view-all {
        color: #3b82f6;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: underline;
        transition: all 0.3s ease;
    }

    .view-all:hover {
        color: #ffffff;
        background-color: #3b82f6;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        text-decoration: none;
    }

    .card-content {
        padding: 1.5rem;
    }

    /* Course grid for full width */
    .course-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .course-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: #f9fafb;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .course-card:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .course-info h4 {
        font-size: 0.95rem;
        margin-bottom: 0.2rem;
        color: #333;
    }

    .course-info p {
        font-size: 0.85rem;
        color: #666;
    }

    .course-meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.8rem;
    }

    .course-meta span {
        font-size: 0.8rem;
        color: #666;
    }

    /* Assignment list */
    .assignment-list {
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
    }

    .assignment-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.8rem;
        background: #f9fafb;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .assignment-item:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .assignment-info h4 {
        font-size: 0.9rem;
        margin-bottom: 0.2rem;
        color: #333;
    }

    .assignment-info p {
        font-size: 0.8rem;
        color: #666;
    }

    .due-date {
        font-size: 0.75rem;
        color: #3b82f6;
        font-weight: 500;
    }

    .assignment-status {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
    }

    /* Submission list */
    .submission-list {
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
    }

    .submission-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.8rem;
        background: #f9fafb;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .submission-item:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .submission-info h4 {
        font-size: 0.9rem;
        margin-bottom: 0.2rem;
        color: #333;
    }

    .submission-info p {
        font-size: 0.8rem;
        color: #666;
    }

    .submit-date {
        font-size: 0.75rem;
        color: #666;
    }

    .submission-status {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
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

    .btn-small {
        padding: 0.3rem 0.6rem;
        font-size: 0.75rem;
    }

    /* Status badges */
    .status {
        padding: 0.2rem 0.5rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border: 1px solid #E5E7EB;
        color: #333333;
    }

    .status.pending { 
        background-color: #dbeafe; 
        color: #1e40af;
    }
    .status.submitted { 
        background-color: #dbeafe; 
        color: #1e40af;
    }
    .status.graded { 
        background-color: #dbeafe; 
        color: #1e40af;
    }
    .status.overdue { 
        background-color: #fee2e2; 
        color: #dc2626;
        border-color: #fecaca;
    }

    /* Grade display */
    .grade {
        font-weight: 700;
        color: #3b82f6;
        font-size: 0.85rem;
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .dashboard-container {
            padding: 1.5rem;
        }

        .stats-section {
            gap: 1.5rem;
        }

        .page-header h2 {
            font-size: 1.6rem;
        }

        .course-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
        }

        .stats-section {
            flex-direction: column;
            gap: 1rem;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .page-header h2 {
            font-size: 1.4rem;
            padding-left: 1rem;
        }

        .stats-container {
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            padding: 1rem;
        }

        .card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .card-content {
            padding: 1rem;
        }

        .course-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection