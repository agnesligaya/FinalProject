@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h2>Dashboard</h2>
    </div>

    @if(auth()->user()->isInstructor())
        <!-- Instructor Dashboard -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['activeAssignments'] }}</h3>
                    <p>Active Assignments</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['submissionsToGrade'] }}</h3>
                    <p>Submissions to Grade</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chalkboard"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['courses'] }}</h3>
                    <p>Courses</p>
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
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Recent Submissions</h3>
                <a href="{{ route('courses.index') }}" class="view-all">View All</a>
            </div>
            <div class="card-content">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Student</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSubmissions as $submission)
                            <tr>
                                <td>{{ $submission->assignment->title }}</td>
                                <td>{{ $submission->student->name }}</td>
                                <td>{{ $submission->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <span class="status {{ $submission->status }}">
                                        {{ ucfirst($submission->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($submission->status === 'graded')
                                        <a href="#" class="btn btn-small btn-outline">View</a>
                                    @else
                                        <a href="#" class="btn btn-small btn-primary">Grade</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center;">No submissions yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- Student Dashboard -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['pending'] }}</h3>
                    <p>Pending Assignments</p>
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

        <div class="card">
            <div class="card-header">
                <h3>Upcoming Assignments</h3>
                <a href="{{ route('courses.index') }}" class="view-all">View All</a>
            </div>
            <div class="card-content">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Course</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($upcomingAssignments as $assignment)
                            <tr>
                                <td>{{ $assignment->title }}</td>
                                <td>{{ $assignment->course->code }}</td>
                                <td>{{ $assignment->due_date->format('Y-m-d') }}</td>
                                <td>
                                    @if($assignment->submissions->count() > 0)
                                        <span class="status submitted">Submitted</span>
                                    @else
                                        <span class="status pending">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($assignment->submissions->count() > 0)
                                        <a href="#" class="btn btn-small btn-outline">View</a>
                                    @else
                                        <a href="#" class="btn btn-small btn-primary">Submit</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center;">No upcoming assignments</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection