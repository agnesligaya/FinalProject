@extends('layouts.app')

@section('title', 'Assignment Details')

@section('content')
<div id="instructor-dashboard" class="tab-content active">
    <div class="dashboard-container">
        <div class="page-header">
            <h2>Assignment Details</h2>
            <div class="header-actions">
                <a href="{{ route('instructor.assignments') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Assignments
                </a>
            </div>
        </div>

        <div class="assignment-details">
            <!-- Assignment Info -->
            <div class="card">
                <div class="card-header">
                    <h3>{{ $assignment->title }}</h3>
                    <span class="status {{ $assignment->status }}">{{ ucfirst($assignment->status) }}</span>
                </div>
                <div class="card-content">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Course</div>
                            <div class="info-value">{{ $assignment->course->code }} - {{ $assignment->course->name }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Due Date</div>
                            <div class="info-value">{{ $assignment->due_date->format('M d, Y H:i') }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Max Score</div>
                            <div class="info-value">{{ $assignment->max_score }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Submissions</div>
                            <div class="info-value">{{ $assignment->submissions->count() }} / {{ $assignment->course->students->count() }}</div>
                        </div>
                    </div>
                    
                    @if($assignment->description)
                        <div class="description-section">
                            <h4>Description</h4>
                            <p>{{ $assignment->description }}</p>
                        </div>
                    @endif
                    
                    @if($assignment->instructions)
                        <div class="instructions-section">
                            <h4>Instructions</h4>
                            <p>{{ $assignment->instructions }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Submissions -->
            <div class="card">
                <div class="card-header">
                    <h3>Student Submissions</h3>
                </div>
                <div class="card-content">
                    @if($assignment->submissions->count() > 0)
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Email</th>
                                        <th>Submitted At</th>
                                        <th>Status</th>
                                        <th>Score</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assignment->submissions as $submission)
                                        <tr>
                                            <td>{{ $submission->student->name }}</td>
                                            <td>{{ $submission->student->email }}</td>
                                            <td>{{ $submission->submitted_at->format('M d, Y H:i') }}</td>
                                            <td>
                                                <span class="status {{ $submission->status }}">
                                                    {{ ucfirst($submission->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($submission->score !== null)
                                                    <span class="grade">{{ $submission->score }}/{{ $assignment->max_score }}</span>
                                                @else
                                                    <span class="grade">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="{{ route('instructor.submissions.show', $submission) }}" class="btn btn-small btn-outline">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    @if($submission->status == 'submitted')
                                                        <a href="{{ route('instructor.grading.create', $submission) }}" class="btn btn-small btn-primary">
                                                            <i class="fas fa-star"></i> Grade
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p style="text-align: center; color: #666;">No submissions yet.</p>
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
        padding: 2rem;
        margin: 0 auto;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .page-header h2 {
        font-size: 1.6rem;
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

    .header-actions {
        display: flex;
        gap: 1rem;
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

    /* Cards */
    .card {
        background-color: #FFFFFF;
        border: 2px solid #E5E7EB;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 1.5rem;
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
        margin: 0;
    }

    .card-content {
        padding: 1.2rem;
    }

    /* Assignment Details */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .info-label {
        font-size: 0.8rem;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
    }

    .info-value {
        font-size: 0.9rem;
        color: #333;
        font-weight: 500;
    }

    .description-section,
    .instructions-section {
        margin-top: 1.5rem;
    }

    .description-section h4,
    .instructions-section h4 {
        font-size: 1rem;
        color: #333;
        margin: 0 0 0.5rem 0;
    }

    .description-section p,
    .instructions-section p {
        color: #4b5563;
        line-height: 1.6;
        margin: 0;
    }

    /* Table Styles */
    .table-responsive {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table th,
    .data-table td {
        padding: 0.8rem;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    .data-table th {
        background-color: #f9fafb;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        color: #333;
    }

    .data-table td {
        font-size: 0.85rem;
    }

    .data-table tr:hover {
        background-color: #f9fafb;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    /* Status Badge */
    .status {
        padding: 0.2rem 0.5rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status.active {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .status.completed {
        background-color: #d1fae5;
        color: #065f46;
    }

    .status.overdue {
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

        .info-grid {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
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

        .header-actions {
            flex-direction: column;
            width: 100%;
        }

        .card-content {
            padding: 1rem;
        }

        .data-table {
            font-size: 0.8rem;
        }

        .data-table th,
        .data-table td {
            padding: 0.6rem;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>
@endsection