@extends('layouts.app')

@section('title', 'Manage Courses')

@section('content')
<div id="admin-dashboard" class="tab-content active">
    <div class="dashboard-container">
        <div class="page-header">
            <h2>Manage Courses</h2>
            <div class="header-actions">
                <button type="button" class="btn btn-primary" onclick="openAddCourseModal()">
                    <i class="fas fa-plus"></i> Add Course
                </button>
            </div>
        </div>

        <!-- Courses Table -->
        <div class="card">
            <div class="card-content">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Instructor</th>
                                <th>Students</th>
                                <th>Assignments</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                                <tr>
                                    <td>{{ $course->code }}</td>
                                    <td>{{ $course->name }}</td>
                                    <td>{{ $course->instructor ? $course->instructor->name : 'Not Assigned' }}</td>
                                    <td>{{ $course->students_count }}</td>
                                    <td>{{ $course->assignments_count }}</td>
                                    <td>
                                        <span class="status {{ $course->status }}">{{ ucfirst($course->status) }}</span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button type="button" class="btn btn-small btn-outline" onclick="editCourse({{ $course->id }}, '{{ $course->code }}', '{{ $course->name }}', '{{ $course->description }}', {{ $course->instructor_id }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('Are you sure you want to delete this course?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center;">No courses found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Course Modal -->
<div id="addCourseModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Course</h3>
            <span class="close" onclick="closeAddCourseModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addCourseForm" action="{{ route('admin.courses.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="code">Course Code</label>
                    <input type="text" id="code" name="code" required>
                </div>
                <div class="form-group">
                    <label for="name">Course Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="instructor_id">Instructor</label>
                    <select id="instructor_id" name="instructor_id" required>
                        <option value="">Select Instructor</option>
                        @foreach($instructors as $instructor)
                            <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeAddCourseModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Course</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Course Modal -->
<div id="editCourseModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Course</h3>
            <span class="close" onclick="closeEditCourseModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editCourseForm" action="" method="POST" data-update-url="{{ route('admin.courses.update', ['course' => '__ID__']) }}">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_course_id" name="course_id">
                <div class="form-group">
                    <label for="edit_code">Course Code</label>
                    <input type="text" id="edit_code" name="code" required>
                </div>
                <div class="form-group">
                    <label for="edit_name">Course Name</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="edit_instructor_id">Instructor</label>
                    <select id="edit_instructor_id" name="instructor_id" required>
                        <option value="">Select Instructor</option>
                        @foreach($instructors as $instructor)
                            <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_status">Status</label>
                    <select id="edit_status" name="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeEditCourseModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Course</button>
                </div>
            </form>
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

    .btn-danger {
        background-color: #ef4444;
        color: #ffffff;
        border-color: #ef4444;
    }

    .btn-danger:hover {
        background-color: #dc2626;
        color: #ffffff;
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
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .card-content {
        padding: 1.2rem;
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

    .status.inactive {
        background-color: #f3f4f6;
        color: #6b7280;
    }

    .status.archived {
        background-color: #fef3c7;
        color: #92400e;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 5% auto;
        padding: 0;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.8rem 1.2rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .modal-header h3 {
        margin: 0;
        font-size: 1rem;
        color: #333;
    }

    .close {
        font-size: 1.2rem;
        font-weight: bold;
        cursor: pointer;
        color: #666;
    }

    .close:hover {
        color: #000;
    }

    .modal-body {
        padding: 1.2rem;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 1rem;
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

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.8rem;
        margin-top: 1.2rem;
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .dashboard-container {
            padding: 1.5rem;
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

        .modal-content {
            width: 95%;
            margin: 10% auto;
            max-width: 400px;
        }

        .form-actions {
            flex-direction: column;
        }

        .action-buttons {
            flex-direction: column;
        }

        .data-table {
            font-size: 0.8rem;
        }

        .data-table th,
        .data-table td {
            padding: 0.6rem;
        }

        .card-content {
            padding: 1rem;
        }

        .modal-body {
            padding: 1rem;
        }
    }
</style>

<script>
    function openAddCourseModal() {
        document.getElementById('addCourseModal').style.display = 'block';
    }

    function closeAddCourseModal() {
        document.getElementById('addCourseModal').style.display = 'none';
        document.getElementById('addCourseForm').reset();
    }

    function editCourse(id, code, name, description, instructorId) {
        document.getElementById('edit_course_id').value = id;
        document.getElementById('edit_code').value = code;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_description').value = description;
        document.getElementById('edit_instructor_id').value = instructorId;
        
        const form = document.getElementById('editCourseForm');
        form.action = form.dataset.updateUrl.replace('__ID__', id);
        
        document.getElementById('editCourseModal').style.display = 'block';
    }

    function closeEditCourseModal() {
        document.getElementById('editCourseModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
</script>
@endsection