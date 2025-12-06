@extends('layouts.app')

@section('title', 'Course Details - {{ $course->code }}')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h2>Course Details</h2>
        <div class="header-actions">
            <a href="{{ route('instructor.courses') }}" class="btn btn-outline">Back to Courses</a>
            <a href="{{ route('instructor.assignments.create', ['course_id' => $course->id]) }}" class="btn btn-primary">Add Assignment</a>
        </div>
    </div>

    <!-- Course Information -->
    <div class="card">
        <div class="card-header">
            <h3>Course Information</h3>
        </div>
        <div class="card-content">
            <div class="course-info">
                <div class="info-row">
                    <div class="info-label">Course Code:</div>
                    <div class="info-value">{{ $course->code }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Course Name:</div>
                    <div class="info-value">{{ $course->name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status:</div>
                    <div class="info-value">
                        <span class="status {{ $course->status }}">{{ ucfirst($course->status) }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Description:</div>
                    <div class="info-value">{{ $course->description }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Statistics -->
    <div class="stats-container">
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
                <i class="fas fa-tasks"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $stats['totalAssignments'] }}</h3>
                <p>Assignments</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-file-upload"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $stats['submittedAssignments'] }}</h3>
                <p>Submissions</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $stats['gradedAssignments'] }}</h3>
                <p>Graded</p>
            </div>
        </div>
    </div>

    <!-- Course Tabs -->
    <div class="card">
        <div class="card-header">
            <div class="tabs">
                <button class="tab-btn active" data-tab="students">Students ({{ $stats['totalStudents'] }})</button>
                <button class="tab-btn" data-tab="assignments">Assignments ({{ $stats['totalAssignments'] }})</button>
            </div>
        </div>
        <div class="card-content">
            <!-- Students Tab -->
            <div id="students-tab" class="tab-content active">
                @if($course->students->count() > 0)
                    <div class="students-list">
                        @foreach($course->students as $student)
                            <div class="student-item">
                                <div class="student-info">
                                    <h4>{{ $student->name }}</h4>
                                    <p>{{ $student->email }}</p>
                                </div>
                                <div class="student-meta">
                                    <span class="enrollment-date">Enrolled: {{ $student->pivot->enrolled_at->format('M d, Y') }}</span>
                                    <span class="status {{ $student->pivot->status }}">{{ ucfirst($student->pivot->status) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="no-data">No students enrolled in this course yet.</p>
                @endif
            </div>

            <!-- Assignments Tab -->
            <div id="assignments-tab" class="tab-content">
                @if($course->assignments->count() > 0)
                    <div class="assignments-list">
                        @foreach($course->assignments as $assignment)
                            <div class="assignment-item">
                                <div class="assignment-info">
                                    <h4>{{ $assignment->title }}</h4>
                                    <p>{{ $assignment->description }}</p>
                                    <div class="assignment-meta">
                                        <span class="due-date">Due: {{ $assignment->due_date->format('M d, Y H:i') }}</span>
                                        <span class="max-score">Max Score: {{ $assignment->max_score }}</span>
                                    </div>
                                </div>
                                <div class="assignment-actions">
                                    <span class="status {{ $assignment->status }}">{{ ucfirst($assignment->status) }}</span>
                                    <div class="submission-count">
                                        {{ $assignment->submissions->count() }} / {{ $stats['totalStudents'] }} submissions
                                    </div>
                                    <div class="action-buttons">
                                        <a href="{{ route('instructor.assignments.show', $assignment) }}" class="btn btn-small btn-outline">View</a>
                                        <a href="{{ route('instructor.assignments.edit', $assignment) }}" class="btn btn-small btn-primary">Edit</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="no-data">No assignments for this course yet.</p>
                    <div class="text-center mt-3">
                        <a href="{{ route('instructor.assignments.create', ['course_id' => $course->id]) }}" class="btn btn-primary">Create First Assignment</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // Tab functionality
    document.addEventListener('DOMContentLoaded', function() {
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const tabId = btn.getAttribute('data-tab');
                
                // Remove active class from all buttons and contents
                tabBtns.forEach(b => b.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked button and corresponding content
                btn.classList.add('active');
                document.getElementById(`${tabId}-tab`).classList.add('active');
            });
        });
    });
</script>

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

    .btn-small {
        padding: 0.3rem 0.6rem;
        font-size: 0.7rem;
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

    /* Course Information */
    .course-info {
        display: grid;
        grid-template-columns: 150px 1fr;
        gap: 0.8rem;
    }

    .info-row {
        display: contents;
    }

    .info-label {
        font-weight: 600;
        color: #374151;
        padding: 0.5rem 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .info-value {
        padding: 0.5rem 0;
        border-bottom: 1px solid #f3f4f6;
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

    /* Tabs */
    .tabs {
        display: flex;
        gap: 0.5rem;
    }

    .tab-btn {
        padding: 0.5rem 1rem;
        background: transparent;
        border: none;
        border-bottom: 2px solid transparent;
        font-weight: 600;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .tab-btn.active {
        color: #3b82f6;
        border-bottom-color: #3b82f6;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    /* Students List */
    .students-list {
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
    }

    .student-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.8rem;
        background: #f9fafb;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .student-item:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .student-info h4 {
        font-size: 0.9rem;
        margin-bottom: 0.2rem;
        color: #333;
    }

    .student-info p {
        font-size: 0.8rem;
        color: #666;
    }

    .student-meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.3rem;
    }

    .enrollment-date {
        font-size: 0.75rem;
        color: #666;
    }

    /* Assignments List */
    .assignments-list {
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
    }

    .assignment-item {
        display: flex;
        justify-content: space-between;
        padding: 0.8rem;
        background: #f9fafb;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .assignment-item:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .assignment-info {
        flex: 1;
    }

    .assignment-info h4 {
        font-size: 0.9rem;
        margin-bottom: 0.2rem;
        color: #333;
    }

    .assignment-info p {
        font-size: 0.8rem;
        color: #666;
        margin-bottom: 0.5rem;
    }

    .assignment-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.75rem;
        color: #666;
    }

    .due-date {
        color: #3b82f6;
        font-weight: 500;
    }

    .assignment-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.5rem;
    }

    .submission-count {
        font-size: 0.75rem;
        color: #666;
    }

    .action-buttons {
        display: flex;
        gap: 0.3rem;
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

    .status.submitted {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .status.graded {
        background-color: #d1fae5;
        color: #065f46;
    }

    /* No data message */
    .no-data {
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

        .course-info {
            grid-template-columns: 1fr;
            gap: 0.5rem;
        }

        .info-label {
            padding: 0.3rem 0;
            font-weight: 600;
        }

        .info-value {
            padding: 0.3rem 0;
        }

        .tabs {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .student-item,
        .assignment-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .student-meta,
        .assignment-actions {
            align-items: flex-start;
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .stat-card {
            flex: 0 0 100%;
        }
    }
</style>
@endsection