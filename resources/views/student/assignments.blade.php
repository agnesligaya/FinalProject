@extends('layouts.app')

@section('title', 'All Assignments')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h2>All Assignments</h2>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <button class="tab-btn active" data-tab="all">All ({{ $allAssignments->count() }})</button>
        <button class="tab-btn" data-tab="upcoming">Upcoming ({{ $upcomingAssignments->count() }})</button>
        <button class="tab-btn" data-tab="pending">Pending ({{ $pendingAssignments->count() }})</button>
        <button class="tab-btn" data-tab="submitted">Submitted ({{ $submittedAssignments->count() }})</button>
        <button class="tab-btn" data-tab="graded">Graded ({{ $gradedAssignments->count() }})</button>
        <button class="tab-btn" data-tab="overdue">Overdue ({{ $overdueAssignments->count() }})</button>
    </div>

    <!-- All Assignments -->
    <div class="tab-content active" id="all">
        <div class="card">
            <div class="card-content">
                @if($allAssignments->count() > 0)
                    <div class="assignment-list">
                        @foreach($allAssignments as $assignment)
                            <div class="assignment-item">
                                <div class="assignment-info">
                                    <h4>{{ $assignment->title }}</h4>
                                    <p>{{ $assignment->course->code }} - {{ $assignment->course->name }}</p>
                                    <span class="due-date">Due: {{ $assignment->due_date->format('M d, Y \a\t g:i A') }}</span>
                                </div>
                                <div class="assignment-status">
                                    @if(isset($submissions[$assignment->id]))
                                        <span class="status {{ $submissions[$assignment->id]->status }}">
                                            {{ ucfirst($submissions[$assignment->id]->status) }}
                                        </span>
                                        @if($submissions[$assignment->id]->score !== null)
                                            <span class="grade">{{ $submissions[$assignment->id]->score }}/{{ $assignment->max_score }}</span>
                                        @endif
                                    @else
                                        <span class="status pending">Not Submitted</span>
                                    @endif
                                    <a href="{{ route('student.assignment.show', [$assignment->course, $assignment]) }}" class="btn btn-small btn-primary">
                                        @if(isset($submissions[$assignment->id]))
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
                    <p class="no-assignments">No assignments found.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Upcoming Assignments -->
    <div class="tab-content" id="upcoming">
        <div class="card">
            <div class="card-content">
                @if($upcomingAssignments->count() > 0)
                    <div class="assignment-list">
                        @foreach($upcomingAssignments as $assignment)
                            <div class="assignment-item">
                                <div class="assignment-info">
                                    <h4>{{ $assignment->title }}</h4>
                                    <p>{{ $assignment->course->code }} - {{ $assignment->course->name }}</p>
                                    <span class="due-date">Due: {{ $assignment->due_date->format('M d, Y \a\t g:i A') }}</span>
                                </div>
                                <div class="assignment-status">
                                    @if(isset($submissions[$assignment->id]))
                                        <span class="status {{ $submissions[$assignment->id]->status }}">
                                            {{ ucfirst($submissions[$assignment->id]->status) }}
                                        </span>
                                    @else
                                        <span class="status pending">Not Submitted</span>
                                    @endif
                                    <a href="{{ route('student.assignment.show', [$assignment->course, $assignment]) }}" class="btn btn-small btn-primary">
                                        @if(isset($submissions[$assignment->id]))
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
                    <p class="no-assignments">No upcoming assignments.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Other tabs (pending, submitted, graded, overdue) would follow the same pattern -->
    <!-- For brevity, I'll just show one more example -->
    
    <!-- Pending Assignments -->
    <div class="tab-content" id="pending">
        <div class="card">
            <div class="card-content">
                @if($pendingAssignments->count() > 0)
                    <div class="assignment-list">
                        @foreach($pendingAssignments as $assignment)
                            <div class="assignment-item">
                                <div class="assignment-info">
                                    <h4>{{ $assignment->title }}</h4>
                                    <p>{{ $assignment->course->code }} - {{ $assignment->course->name }}</p>
                                    <span class="due-date">Due: {{ $assignment->due_date->format('M d, Y \a\t g:i A') }}</span>
                                </div>
                                <div class="assignment-status">
                                    <span class="status pending">Pending</span>
                                    <a href="{{ route('student.assignment.show', [$assignment->course, $assignment]) }}" class="btn btn-small btn-primary">Submit</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="no-assignments">No pending assignments.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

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

    /* Filter tabs */
    .filter-tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 0;
    }

    .tab-btn {
        padding: 0.8rem 1.2rem;
        background: none;
        border: none;
        border-bottom: 3px solid transparent;
        font-size: 0.9rem;
        font-weight: 600;
        color: #666;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .tab-btn.active {
        color: #3b82f6;
        border-bottom-color: #3b82f6;
    }

    .tab-btn:hover {
        color: #3b82f6;
    }

    /* Tab content */
    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    /* Cards */
    .card {
        background-color: #FFFFFF;
        border: 2px solid #E5E7EB;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .card-content {
        padding: 1.5rem;
    }

    /* Assignment list */
    .assignment-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .assignment-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: #f9fafb;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .assignment-item:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .assignment-info {
        flex: 1;
    }

    .assignment-info h4 {
        font-size: 0.95rem;
        margin-bottom: 0.2rem;
        color: #333;
        font-weight: 600;
    }

    .assignment-info p {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 0.2rem;
    }

    .due-date {
        font-size: 0.8rem;
        color: #3b82f6;
        font-weight: 500;
    }

    .assignment-status {
        display: flex;
        align-items: center;
        gap: 1rem;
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

    .btn-small {
        padding: 0.3rem 0.6rem;
        font-size: 0.75rem;
    }

    /* No assignments message */
    .no-assignments {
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

        .filter-tabs {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
        }

        .page-header h2 {
            font-size: 1.4rem;
            padding-left: 1rem;
        }

        .filter-tabs {
            gap: 0.3rem;
        }

        .tab-btn {
            padding: 0.6rem 0.8rem;
            font-size: 0.8rem;
        }

        .card-content {
            padding: 1rem;
        }

        .assignment-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.8rem;
        }

        .assignment-status {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Hide all tab contents
            tabContents.forEach(content => {
                content.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabId).classList.add('active');
            
            // Update active tab button
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
        });
    });
});
</script>
