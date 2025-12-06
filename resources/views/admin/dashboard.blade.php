@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div id="admin-dashboard" class="tab-content active">
    <div class="dashboard-container">
        <div class="page-header">
            <h2>Admin Dashboard</h2>
            <div class="header-actions">
                <a href="{{ route('admin.users') }}" class="btn btn-primary">Manage Users</a>
                <a href="{{ route('admin.courses') }}" class="btn btn-primary">Manage Courses</a>
            </div>
        </div>

        <!-- Stats Cards -->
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

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h3>Quick Actions</h3>
            </div>
            <div class="card-content">
                <div class="quick-actions-grid">
                    <a href="{{ route('admin.users') }}" class="quick-action-card">
                        <i class="fas fa-user-plus"></i>
                        <h4>Add User</h4>
                        <p>Create new student or instructor account</p>
                    </a>
                    <a href="{{ route('admin.courses') }}" class="quick-action-card">
                        <i class="fas fa-plus-circle"></i>
                        <h4>Add Course</h4>
                        <p>Create new course and assign instructor</p>
                    </a>
                    <a href="{{ route('admin.assignments') }}" class="quick-action-card">
                        <i class="fas fa-plus-square"></i>
                        <h4>Add Assignment</h4>
                        <p>Create new assignment for any course</p>
                    </a>
                    <a href="{{ route('admin.reports') }}" class="quick-action-card">
                        <i class="fas fa-chart-bar"></i>
                        <h4>View Reports</h4>
                        <p>Generate system reports and analytics</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Admin Dashboard Styles */
    .dashboard-container {
        width: 100%;
        max-width: 1800px;
        padding: 2rem;
        margin: 0 auto;
    }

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

    /* Stats Cards */
    .stats-container {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: #f0f7ff;
        border-radius: 12px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
        justify-content: flex-start;
    }

    .stat-card {
        background: #dbeafe;
        border: 2px solid #bfdbfe;
        border-radius: 12px;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        flex: 0 0 calc(20% - 1.5rem); /* 5 cards per row with gap */
        max-width: 220px;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.25);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        background-color: #3b82f6;
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
    }

    .stat-icon i {
        font-size: 1.5rem;
    }

    .stat-info h3 {
        font-size: 1.6rem;
        margin-bottom: 0.2rem;
        color: #1e40af;
    }

    .stat-info p {
        color: #1e3a8a;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Quick Actions */
    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
    }

    .quick-action-card {
        background: #ffffff;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 1.2rem;
        text-align: center;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .quick-action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        border-color: #3b82f6;
    }

    .quick-action-card i {
        font-size: 2rem;
        color: #3b82f6;
        margin-bottom: 0.8rem;
    }

    .quick-action-card h4 {
        font-size: 1rem;
        margin-bottom: 0.4rem;
        color: #333;
    }

    .quick-action-card p {
        font-size: 0.8rem;
        color: #666;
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
    }

    .card-content {
        padding: 1.5rem;
    }

    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .dashboard-container {
            padding: 1.5rem;
        }

        .stat-card {
            flex: 0 0 calc(25% - 1.5rem); /* 4 cards per row with gap */
        }

        .quick-actions-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }

    @media (max-width: 992px) {
        .stat-card {
            flex: 0 0 calc(33.333% - 1.5rem); /* 3 cards per row with gap */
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

        .stats-container {
            padding: 1rem;
            gap: 1rem;
        }

        .stat-card {
            flex: 0 0 calc(50% - 1rem); /* 2 cards per row with gap */
            max-width: none;
        }

        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .stat-card {
            flex: 0 0 100%; /* 1 card per row */
        }
    }
</style>
@endsection