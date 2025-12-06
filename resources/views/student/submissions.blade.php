@extends('layouts.app')

@section('title', 'My Submissions')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h2>My Submissions</h2>
    </div>

    <div class="card">
        <div class="card-content">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Assignment</th>
                        <th>Course</th>
                        <th>Submitted Date</th>
                        <th>Status</th>
                        <th>Grade</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr>
                            <td>{{ $submission->assignment->title }}</td>
                            <td>{{ $submission->assignment->course->code }}</td>
                            <td>{{ $submission->submitted_at->format('M d, Y') }}</td>
                            <td>
                                <span class="status {{ $submission->status }}">
                                    {{ ucfirst($submission->status) }}
                                </span>
                            </td>
                            <td>
                                @if($submission->score !== null)
                                    <span class="grade">{{ $submission->score }}/{{ $submission->assignment->max_score }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('student.submission.show', $submission) }}" class="btn btn-small btn-outline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">No submissions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection