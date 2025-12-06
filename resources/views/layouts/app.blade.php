<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Assignment Submission System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Import Century Gothic Font */
        @import url('https://fonts.googleapis.com/css2?family=Century+Gothic&display=swap');
        
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Century Gothic', sans-serif;
        }

        body {
            background-color: #F9FAFB !important; 
            color: #333333 !important;
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            cursor: pointer;
            border: none;
            outline: none;
            background: none;
            font-family: 'Century Gothic', sans-serif;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 3rem;
            background-color: #F9FAFB !important; /* Changed to off-white */
            color: #333333 !important;
            border-bottom: 2px solid #3b82f6; /* Changed to blue border */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo i {
            font-size: 2.5rem;
            color: #3b82f6;
        }

        .logo h1 {
            font-size: 2.5rem; 
            font-weight: 900; 
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #3b82f6 !important; 
            text-shadow: 0 0 10px rgba(0, 0, 0, 0.3); 
        }

        /* Main Content */
        .main-content {
            display: flex;
            flex: 1;
            background-color: #F9FAFB; /* Changed to off-white */
        }

        .content {
            padding: 2rem;
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            position: relative;
        }

        /* User Menu */
        .user-menu-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 2rem;
            margin-top: 1rem;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.5rem 1rem;
            background-color: #f0f7ff;
            border-radius: 8px;
            border: 1px solid #dbeafe;
        }

        .user-info i {
            font-size: 1.5rem;
            color: #3b82f6;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 1rem;
            color: #333333;
        }

        .user-role {
            font-size: 0.8rem;
            color: #666666;
            margin-top: 0.2rem;
        }

        /* Tabs */
        .tabs-container {
            position: absolute;
            top: 0;
            right: 0;
        }

        .tabs {
            display: flex;
            background-color: #3b82f6;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .tab-button {
            padding: 0.8rem 1.5rem;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            color: #ffffff;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        .tab-button:last-child {
            border-right: none;
        }

        .tab-button.active {
            background-color: #1d4ed8;
            color: #ffffff;
        }

        .tab-button.inactive {
            background-color: #9ca3af;
            color: #e5e7eb;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .tab-button i {
            font-size: 1.2rem;
        }

        /* Tab Content */
        .tab-content {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
            margin-top: 1rem;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Dashboard Container */
        .dashboard-container {
            background-color: #EFF6FF; /* Light blue as shown in the picture */
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.05);
            width: 100%; /* Full width */
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-header h2 {
            font-size: 2rem; /* Larger for desktop */
            color: #000000; /* Changed to black */
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-left: 1.5rem; /* Indented */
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
            background-color: #3b82f6; /* Blue accent bar */
            border-radius: 3px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Buttons */
        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            min-height: 42px;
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
            background-color: #dc2626; /* Updated red color for caution */
            color: #ffffff;
            border-color: #dc2626;
        }

        .btn-danger:hover {
            background-color: #b91c1c;
            color: #ffffff;
            border-color: #b91c1c;
        }

        .btn-caution {
            background-color: #ffffff;
            color: #dc2626;
            border-color: #dc2626;
        }

        .btn-caution:hover {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            min-height: 36px;
        }

        /* Cards */
        .card {
            background-color: #FFFFFF; /* Changed to white for better contrast */
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 1.8rem;
            border-bottom: 2px solid #E5E7EB;
            background-color: #FFFFFF; /* Changed to white */
        }

        .card-header h3 {
            font-size: 1.4rem;
            color: #000000; /* Changed to black */
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .view-all {
            color: #3b82f6;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: underline;
            transition: all 0.3s ease;
        }

        .view-all:hover {
            color: #ffffff;
            background-color: #3b82f6;
            padding: 0.3rem 0.7rem;
            border-radius: 4px;
            text-decoration: none;
        }

        .card-content {
            padding: 1.8rem;
        }

        /* Stats Container */
        .stats-container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin-bottom: 2.5rem;
            justify-content: flex-start;
            background-color: #f0f7ff; /* Light blue-gray that blends well */
            padding: 2rem;
            border-radius: 12px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        /* Stats Cards */
        .stat-card {
            background-color: #dbeafe; /* Light blue that blends well */
            border: 2px solid #bfdbfe; /* Light blue border */
            border-radius: 12px;
            padding: 1.8rem;
            display: flex;
            align-items: center;
            gap: 1.8rem;
            flex: 1;
            min-width: 280px;
            max-width: 320px;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(59, 130, 246, 0.25);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            background-color: #3b82f6;
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        }

        .stat-icon.caution {
            background-color: #dc2626; /* Red for caution */
            box-shadow: 0 4px 8px rgba(220, 38, 38, 0.3);
        }

        .stat-icon i {
            font-size: 2rem;
        }

        .stat-info h3 {
            font-size: 2.2rem;
            margin-bottom: 0.3rem;
            color: #1e40af; /* Dark blue for better contrast */
            font-weight: 700;
        }

        .stat-info.caution h3 {
            color: #b91c1c; /* Dark red for caution */
        }

        .stat-info p {
            color: #1e3a8a; /* Darker blue for better contrast */
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            padding: 1rem;
            border-bottom: 2px solid #E5E7EB;
            color: #000000; /* Changed to black */
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background-color: #f9fafb;
        }

        .data-table td {
            padding: 1rem;
            border-bottom: 1px solid #E5E7EB;
            font-weight: 500;
            color: #333333;
            font-size: 1rem;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover {
            background-color: #f9fafb;
        }

        .status {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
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
            color: #dc2626; /* Updated red color */
            border-color: #fecaca;
        }

        .grade {
            font-weight: 700;
            color: #3b82f6;
            font-size: 1.2rem;
        }

        /* Course Grid */
        .course-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: flex-start;
        }

        .course-card {
            background-color: #FFFFFF; /* Changed to white for better contrast */
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            padding: 1.8rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            flex: 1;
            min-width: 280px;
            max-width: 320px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .course-card h4 {
            margin-bottom: 0.8rem;
            color: #000000; /* Changed to black */
            font-size: 1.3rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .course-card p {
            margin-bottom: 1.2rem;
            color: #333333;
            font-size: 1rem;
        }

        .course-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: 1rem;
            color: #666666;
            font-weight: 600;
        }

        .course-card .btn {
            width: 100%;
        }

        /* Action Links */
        .action-link {
            color: #3b82f6;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: underline;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .action-link:hover {
            color: #ffffff;
            background-color: #3b82f6;
            padding: 0.3rem 0.7rem;
            border-radius: 4px;
            text-decoration: none;
        }

        /* Alert/Warning Box */
        .alert {
            padding: 1.2rem 1.8rem;
            border-radius: 8px;
            margin-bottom: 1.8rem;
            display: flex;
            align-items: center;
            gap: 1.2rem;
        }

        .alert-warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            color: #92400e;
        }

        .alert-danger {
            background-color: #fee2e2;
            border-left: 4px solid #dc2626;
            color: #991b1b;
        }

        .alert i {
            font-size: 1.8rem;
        }

        .alert-warning i {
            color: #f59e0b;
        }

        .alert-danger i {
            color: #dc2626;
        }

        /* Footer */
        .footer {
            padding: 1.5rem;
            background-color: #f9fafb;
            color: #333333;
            text-align: center;
            font-size: 1rem;
            font-weight: 600;
            margin-top: auto;
            border-top: 2px solid #3b82f6; /* Changed to blue border */
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .content {
                padding: 1.5rem;
                max-width: 1400px;
            }
            
            .header {
                padding: 1rem 2rem;
            }
            
            .logo h1 {
                font-size: 2.2rem;
            }
            
            .logo i {
                font-size: 2.2rem;
            }
            
            .page-header h2 {
                font-size: 1.8rem;
            }
            
            .stat-card {
                min-width: 250px;
                max-width: 280px;
            }
            
            .course-card {
                min-width: 250px;
                max-width: 280px;
            }
        }

        @media (max-width: 768px) {
            .content {
                padding: 1rem;
                max-width: 100%;
            }
            
            .header {
                padding: 1rem;
                position: relative;
                flex-direction: column;
                gap: 1rem;
            }
            
            .logo {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .logo h1 {
                font-size: 1.7rem; /* Adjusted for mobile */
            }
            
            .user-menu-container {
                margin-bottom: 1rem;
                margin-top: 0.5rem;
            }
            
            .user-menu {
                flex-direction: column;
                align-items: flex-end;
                gap: 0.5rem;
            }
            
            .user-info {
                align-self: flex-end;
            }
            
            .tabs-container {
                position: static;
                margin-bottom: 1rem;
                width: 100%;
            }
            
            .tabs {
                width: 100%;
            }
            
            .tab-button {
                flex: 1;
                justify-content: center;
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }
            
            .tab-content {
                margin-top: 0.5rem;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .page-header h2 {
                font-size: 1.3rem;
                padding-left: 1rem;
            }
            
            .stats-container {
                flex-direction: column;
                align-items: center;
                padding: 1rem;
            }
            
            .stat-card {
                width: 100%;
                max-width: 100%;
            }
            
            .course-grid {
                flex-direction: column;
                align-items: center;
            }
            
            .course-card {
                width: 100%;
                max-width: 100%;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }
            
            .data-table {
                font-size: 0.85rem;
            }
            
            .data-table th, .data-table td {
                padding: 0.6rem;
            }

            .nav-menu {
                position: absolute;
                left: 2rem;
                top: 50%;
                transform: translateY(-50%);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                <h1>Assignment Submission System</h1>
            </div>
            
            <!-- Only show user menu on authenticated pages -->
            @auth
                <div class="user-menu">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <div class="user-details">
                            <span class="user-name" id="user-name">{{ auth()->user()->name }}</span>
                            <span class="user-role" id="user-role">{{ ucfirst(auth()->user()->role) }}</span>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-small">Logout</button>
                    </form>
                </div>
            @endauth
        </header>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Content Area -->
            <main class="content">
                <!-- Only show tabs on authenticated pages -->
                @auth
                    <!-- Tabs  -->
                    <div class="tabs-container">
                        <div class="tabs">
                            <!-- Student Dashboard Tab -->
                            <button class="tab-button {{ auth()->user()->role == 'student' ? 'active' : 'inactive' }}" data-tab="student" {{ auth()->user()->role == 'student' ? '' : 'disabled' }}>
                                <i class="fas fa-user-graduate"></i>
                                <span>Student Dashboard</span>
                            </button>
                            
                            <!-- Instructor Dashboard Tab -->
                            <button class="tab-button {{ auth()->user()->role == 'instructor' ? 'active' : 'inactive' }}" data-tab="instructor" {{ auth()->user()->role == 'instructor' ? '' : 'disabled' }}>
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span>Instructor Dashboard</span>
                            </button>
                        </div>
                    </div>
                @endauth

                @yield('content')
            </main>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; {{ date('Y') }} Assignment Submission System. All rights reserved.</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching functionality
            const tabButtons = document.querySelectorAll('.tab-button:not(.inactive)');
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabName = this.getAttribute('data-tab');
                    
                    // Hide all tab contents
                    document.querySelectorAll('.tab-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    
                    // Show selected tab content
                    const selectedContent = document.getElementById(tabName + '-dashboard');
                    if (selectedContent) {
                        selectedContent.classList.add('active');
                    }
                    
                    // Update active tab button
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>
    @yield('scripts')
</body>
</html>