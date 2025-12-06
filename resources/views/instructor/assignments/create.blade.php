@extends('layouts.app')

@section('title', 'Create Assignment')

@section('content')
<div id="instructor-dashboard" class="tab-content active">
    <div class="dashboard-container">
        <div class="page-header">
            <h2>Create Assignment</h2>
            <div class="header-actions">
                <a href="{{ route('instructor.assignments') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Assignments
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <form action="{{ route('instructor.assignments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-section">
                        <h3>Basic Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="title">Assignment Title *</label>
                                <input type="text" id="title" name="title" required>
                            </div>
                            <div class="form-group">
                                <label for="course_id">Course *</label>
                                <select id="course_id" name="course_id" required>
                                    <option value="">Select a course</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" rows="4" required></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="due_date">Due Date *</label>
                                <input type="datetime-local" id="due_date" name="due_date" required>
                            </div>
                            <div class="form-group">
                                <label for="max_score">Max Score *</label>
                                <input type="number" id="max_score" name="max_score" min="1" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>Additional Settings</h3>
                        <div class="form-group">
                            <label for="instructions">Instructions</label>
                            <textarea id="instructions" name="instructions" rows="3" placeholder="Provide detailed instructions for students..."></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group checkbox-group">
                                <div class="checkbox-container">
                                    <input type="checkbox" id="allow_late_submission" name="allow_late_submission" value="1">
                                    <label for="allow_late_submission">Allow late submissions</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="late_penalty">Late Penalty (%)</label>
                                <input type="number" id="late_penalty" name="late_penalty" min="0" max="100" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>Assignment Files</h3>
                        <div class="form-group">
                            <label for="files">Attach Files</label>
                            <div class="file-upload-container">
                                <input type="file" id="files" name="files[]" multiple accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png">
                                <div class="file-upload-info">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Drag and drop files here or click to browse</p>
                                    <p class="file-types">Supported file types: PDF, DOC, DOCX, TXT, JPG, JPEG, PNG</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="window.history.back()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Assignment</button>
                    </div>
                </form>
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

    .card-content {
        padding: 1.2rem;
    }

    /* Form Styles */
    .form-section {
        margin-bottom: 2rem;
    }

    .form-section h3 {
        font-size: 1rem;
        color: #333;
        margin: 0 0 1rem 0;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .form-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .form-group {
        flex: 1;
        min-width: 250px;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.4rem;
        font-weight: 600;
        color: #333;
        font-size: 0.85rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.6rem;
        border: 2px solid #e1e5e9;
        border-radius: 8px;
        font-size: 0.85rem;
        transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #3b82f6;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .checkbox-container input[type="checkbox"] {
        width: auto;
        margin: 0;
    }

    .checkbox-container label {
        margin: 0;
        font-weight: normal;
        cursor: pointer;
    }

    /* File Upload */
    .file-upload-container {
        position: relative;
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        background-color: #f9fafb;
        transition: all 0.3s ease;
    }

    .file-upload-container:hover {
        border-color: #3b82f6;
        background-color: #eff6ff;
    }

    .file-upload-container input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .file-upload-info {
        pointer-events: none;
    }

    .file-upload-info i {
        font-size: 2rem;
        color: #3b82f6;
        margin-bottom: 0.5rem;
    }

    .file-upload-info p {
        margin: 0.2rem 0;
        color: #6b7280;
    }

    .file-upload-info .file-types {
        font-size: 0.75rem;
        color: #9ca3af;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.8rem;
        margin-top: 2rem;
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .dashboard-container {
            padding: 1.5rem;
        }

        .form-row {
            flex-direction: column;
        }

        .form-group {
            min-width: 100%;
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

        .form-actions {
            flex-direction: column;
        }
    }
</style>
@endsection