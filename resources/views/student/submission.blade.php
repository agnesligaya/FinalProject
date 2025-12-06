@extends('layouts.app')

@section('title', 'Submission Details')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h2>Submission Details</h2>
        <div class="header-actions">
            <a href="{{ route('student.submissions') }}" class="btn btn-outline">Back to Submissions</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Assignment Information</h3>
        </div>
        <div class="card-content">
            <p><strong>Assignment:</strong> {{ $submission->assignment->title }}</p>
            <p><strong>Course:</strong> {{ $submission->assignment->course->code }} - {{ $submission->assignment->course->name }}</p>
            <p><strong>Due Date:</strong> {{ $submission->assignment->due_date->format('M d, Y \a\t g:i A') }}</p>
            <p><strong>Max Score:</strong> {{ $submission->assignment->max_score }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Your Submission</h3>
        </div>
        <div class="card-content">
            <p><strong>Status:</strong> <span class="status {{ $submission->status }}">{{ ucfirst($submission->status) }}</span></p>
            <p><strong>Submitted At:</strong> {{ $submission->submitted_at->format('M d, Y \a\t g:i A') }}</p>
            
            @if($submission->score !== null)
                <p><strong>Grade:</strong> <span class="grade">{{ $submission->score }}/{{ $submission->assignment->max_score }}</span></p>
            @endif
            
            <p><strong>Content:</strong></p>
            <div style="margin-top: 10px; padding: 10px; background-color: #f9f9f9; border-radius: 5px;">
                {{ $submission->content }}
            </div>
            
            @if($submission->feedback)
                <p style="margin-top: 15px;"><strong>Feedback:</strong></p>
                <div style="margin-top: 10px; padding: 10px; background-color: #f9f9f9; border-radius: 5px;">
                    {{ $submission->feedback }}
                </div>
            @endif
            
            @if($submission->file_path)
                <p style="margin-top: 15px;"><strong>Attached File:</strong> <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="action-link">Download</a></p>
            @endif
        </div>
    </div>
</div>
@endsection