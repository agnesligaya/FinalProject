@extends('layouts.app')

@section('title', 'Instructor Dashboard')

@section('content')
<div id="instructor-dashboard" class="tab-content active">
    <div class="dashboard-container">
        <div class="page-header">
            <h2>Instructor Dashboard</h2>
            <div class="header-actions">
                <a href="{{ route('instructor.courses') }}" class="btn btn-primary">My Courses</a>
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
                    <p>Courses</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['totalAssignments'] }}</h3>
                    <p>Assignments</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['totalStudents'] }}</h3>
                    <p>Students</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-file-upload"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['pendingSubmissions'] }}</h3>
                    <p>Pending</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['gradedSubmissions'] }}</h3>
                    <p>Graded</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h3>Quick Actions</h3>
            </div>
            <div class="card-content">
                <div class="quick-actions-grid">
                    <a href="{{ route('instructor.assignments.create') }}" class="quick-action-card">
                        <i class="fas fa-plus-circle"></i>
                        <h4>Create Assignment</h4>
                    </a>
                    <a href="{{ route('instructor.assignments') }}" class="quick-action-card">
                        <i class="fas fa-tasks"></i>
                        <h4>Manage Assignments</h4>
                    </a>
                    <a href="{{ route('instructor.submissions') }}" class="quick-action-card">
                        <i class="fas fa-file-alt"></i>
                        <h4>View Submissions</h4>
                    </a>
                    <a href="{{ route('instructor.reports') }}" class="quick-action-card">
                        <i class="fas fa-chart-bar"></i>
                        <h4>Reports</h4>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Assignments & Submissions Row -->
        <div class="dashboard-row">
            <!-- Recent Assignments -->
            <div class="card">
                <div class="card-header">
                    <h3>Recent Assignments</h3>
                    <a href="{{ route('instructor.assignments') }}" class="view-all">View All</a>
                </div>
                <div class="card-content">
                    @if($recentAssignments->count() > 0)
                        <div class="compact-list">
                            @foreach($recentAssignments as $assignment)
                                <div class="list-item">
                                    <div class="item-info">
                                        <h4>{{ $assignment->title }}</h4>
                                        <p>{{ $assignment->course->code }}</p>
                                    </div>
                                    <div class="item-meta">
                                        <span class="due-date">{{ $assignment->due_date->format('M d') }}</span>
                                        <span class="status {{ $assignment->status }}">{{ ucfirst($assignment->status) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="no-data">No assignments found.</p>
                    @endif
                </div>
            </div>

            <!-- Recent Submissions -->
            <div class="card">
                <div class="card-header">
                    <h3>Recent Submissions</h3>
                    <a href="{{ route('instructor.submissions') }}" class="view-all">View All</a>
                </div>
                <div class="card-content">
                    @if($recentSubmissions->count() > 0)
                        <div class="compact-list">
                            @foreach($recentSubmissions as $submission)
                                <div class="list-item">
                                    <div class="item-info">
                                        <h4>{{ $submission->assignment->title }}</h4>
                                        <p>{{ $submission->student->name }}</p>
                                    </div>
                                    <div class="item-meta">
                                        <span class="submit-date">{{ $submission->submitted_at->format('M d') }}</span>
                                        <span class="status {{ $submission->status }}">{{ ucfirst($submission->status) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="no-data">No submissions found.</p>
                    @endif
                </div>
            </div>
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

    .view-all {
        color: #3b82f6;
        font-size: 0.75rem;
        font-weight: 500;
        text-decoration: underline;
        transition: all 0.2s ease;
    }

    .view-all:hover {
        color: #ffffff;
        background-color: #3b82f6;
        padding: 0.1rem 0.3rem;
        border-radius: 4px;
        text-decoration: none;
    }

    .card-content {
        padding: 0.8rem;
    }

    /* Quick Actions */
    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.8rem;
    }

    .quick-action-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0.8rem;
        text-align: center;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .quick-action-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-color: #3b82f6;
    }

    .quick-action-card i {
        font-size: 1.5rem;
        color: #3b82f6;
        margin-bottom: 0.5rem;
    }

    .quick-action-card h4 {
        font-size: 0.85rem;
        margin-bottom: 0;
        color: #333;
    }

    /* Dashboard Row */
    .dashboard-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    /* Compact List */
    .compact-list {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .list-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem;
        background: #f9fafb;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .list-item:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .item-info h4 {
        font-size: 0.8rem;
        margin-bottom: 0.1rem;
        color: #333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 120px;
    }

    .item-info p {
        font-size: 0.7rem;
        color: #666;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 120px;
    }

    .item-meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.2rem;
    }

    .due-date, .submit-date {
        font-size: 0.7rem;
        color: #3b82f6;
        font-weight: 500;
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

    .status.overdue {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .status.pending {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .status.graded {
        background-color: #d1fae5;
        color: #065f46;
    }

    .status.submitted {
        background-color: #dbeafe;
        color: #1e40af;
    }

    /* No data message */
    .no-data {
        text-align: center;
        color: #666;
        font-size: 0.8rem;
        padding: 1rem 0;
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .dashboard-container {
            padding: 0.8rem;
        }

        .quick-actions-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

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

        .quick-actions-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-row {
            grid-template-columns: 1fr;
        }

        .item-info h4, .item-info p {
            max-width: 100px;
        }
    }

    @media (max-width: 480px) {
        .stat-card {
            flex: 0 0 100%;
        }

        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection