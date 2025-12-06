@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div id="admin-dashboard" class="tab-content active">
    <div class="dashboard-container">
        <div class="page-header">
            <h2>Reports</h2>
            <div class="header-actions">
                <button type="button" class="btn btn-primary" onclick="generateReport()">
                    <i class="fas fa-file-export"></i> Generate Report
                </button>
            </div>
        </div>

        <!-- Report Filters -->
        <div class="card">
            <div class="card-header">
                <h3>Report Filters</h3>
            </div>
            <div class="card-content">
                <form id="reportFilterForm" class="filter-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="report_type">Report Type</label>
                            <select id="report_type" name="report_type">
                                <option value="user_activity">User Activity</option>
                                <option value="course_enrollment">Course Enrollment</option>
                                <option value="assignment_submissions">Assignment Submissions</option>
                                <option value="grade_distribution">Grade Distribution</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="date_range">Date Range</label>
                            <select id="date_range" name="date_range">
                                <option value="last_7_days">Last 7 Days</option>
                                <option value="last_30_days">Last 30 Days</option>
                                <option value="last_90_days">Last 90 Days</option>
                                <option value="this_year">This Year</option>
                                <option value="custom">Custom Range</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="format">Export Format</label>
                            <select id="format" name="format">
                                <option value="pdf">PDF</option>
                                <option value="excel">Excel</option>
                                <option value="csv">CSV</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="resetFilters()">Reset</button>
                        <button type="button" class="btn btn-primary" onclick="applyFilters()">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Report Summary -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['totalUsers'] }}</h3>
                    <p>Total Users</p>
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
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $stats['totalInstructors'] }}</h3>
                    <p>Instructors</p>
                </div>
            </div>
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
        </div>

        <!-- Course Reports Table -->
        <div class="card">
            <div class="card-header">
                <h3>Course Reports</h3>
            </div>
            <div class="card-content">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Students</th>
                                <th>Assignments</th>
                                <th>Submissions</th>
                                <th>Avg. Grade</th>
                                <th>Completion Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courseReports as $report)
                                <tr>
                                    <td>{{ $report['code'] }}</td>
                                    <td>{{ $report['name'] }}</td>
                                    <td>{{ $report['students'] }}</td>
                                    <td>{{ $report['assignments'] }}</td>
                                    <td>{{ $report['submissions'] }}</td>
                                    <td>{{ $report['averageGrade'] }}</td>
                                    <td>{{ $report['completionRate'] }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center;">No course reports available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- User Activity Table -->
        <div class="card">
            <div class="card-header">
                <h3>User Activity</h3>
            </div>
            <div class="card-content">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Last Login</th>
                                <th>Courses</th>
                                <th>Submissions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($userActivities as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>
                                        <span class="role-badge role-{{ $user->role }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>{{ $user->last_login ? $user->last_login->format('M d, Y') : 'Never' }}</td>
                                    <td>{{ $user->courses_count }}</td>
                                    <td>{{ $user->submissions_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align: center;">No user activity data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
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

    /* Stats Cards */
    .stats-container {
        display: flex;
        width: 100%;
        gap: 1rem;
        margin-bottom: 2rem;
        padding: 1rem;
        background: #f0f7ff;
        border-radius: 12px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .stat-card {
        background: #dbeafe;
        border: 2px solid #bfdbfe;
        border-radius: 12px;
        padding: 0.8rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        flex: 1;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.25);
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        background-color: #3b82f6;
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        flex-shrink: 0;
    }

    .stat-icon i {
        font-size: 1.2rem;
    }

    .stat-info {
        flex: 1;
        min-width: 0;
    }

    .stat-info h3 {
        font-size: 1.4rem;
        margin-bottom: 0.1rem;
        color: #1e40af;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .stat-info p {
        color: #1e3a8a;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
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

    /* Filter Form */
    .filter-form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .form-row {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .form-group {
        flex: 1;
        min-width: 200px;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.4rem;
        font-weight: 600;
        color: #333;
        font-size: 0.85rem;
    }

    .form-group select {
        width: 100%;
        padding: 0.6rem;
        border: 2px solid #e1e5e9;
        border-radius: 8px;
        font-size: 0.85rem;
        transition: border-color 0.3s ease;
    }

    .form-group select:focus {
        outline: none;
        border-color: #3b82f6;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.8rem;
    }

    /* Role Badges */
    .role-badge {
        padding: 0.2rem 0.5rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .role-badge.role-student {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .role-badge.role-instructor {
        background-color: #d1fae5;
        color: #065f46;
    }

    .role-badge.role-admin {
        background-color: #fee2e2;
        color: #991b1b;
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

        .stats-container {
            flex-wrap: wrap;
            gap: 0.8rem;
            padding: 0.8rem;
        }

        .stat-card {
            flex: 0 0 calc(50% - 0.4rem);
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

        .form-actions {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .stat-card {
            flex: 0 0 100%;
        }
    }
</style>

<script>
    function generateReport() {
        // Placeholder for report generation functionality
        alert('Report generation feature will be implemented soon.');
    }

    function applyFilters() {
        // Placeholder for applying filters
        alert('Filters will be applied soon.');
    }

    function resetFilters() {
        // Reset form
        document.getElementById('reportFilterForm').reset();
    }
</script>
@endsection