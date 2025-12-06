<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Assignment Submission System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Import Century Gothic Font */
        @import url('https://fonts.googleapis.com/css2?family=Century+Gothic&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Century Gothic', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }

        .welcome-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            max-width: 900px;
            width: 90%;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            max-height: 85vh;
            overflow: hidden;
        }

        .welcome-header {
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .logo {
            margin-bottom: 1rem;
        }

        .logo i {
            font-size: 3.5rem;
            color: #3b82f6;
            margin-bottom: 0.8rem;
        }

        .logo h1 {
            font-size: 2rem;
            color: #333;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .tagline {
            color: #666;
            margin-bottom: 1.5rem;
            font-size: 1rem;
            max-width: 700px;
        }

        .welcome-content {
            display: flex;
            width: 100%;
            gap: 2rem;
            align-items: center;
            flex: 1;
            overflow: hidden;
        }

        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
            flex: 2;
        }

        .feature {
            text-align: left;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #3b82f6;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.05);
        }

        .feature i {
            color: #3b82f6;
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        .feature h3 {
            color: #333;
            font-size: 1rem;
            margin-bottom: 0.3rem;
        }

        .feature p {
            color: #666;
            font-size: 0.9rem;
        }

        .auth-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f0f7ff;
            border-radius: 15px;
            padding: 1.5rem;
        }

        .auth-buttons {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            width: 100%;
            margin-bottom: 1.5rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            color: #3b82f6;
            border: 2px solid #3b82f6;
        }

        .btn-outline:hover {
            background: #3b82f6;
            color: white;
            transform: translateY(-2px);
        }

        .admin-link {
            margin-top: 0.8rem;
            font-size: 0.9rem;
        }

        .admin-link a {
            color: #dc2626;
            text-decoration: none;
            font-weight: 600;
        }

        .admin-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 1024px) {
            .welcome-content {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .features {
                grid-template-columns: 1fr 1fr;
                width: 100%;
            }
            
            .auth-section {
                width: 100%;
                max-width: 400px;
            }
        }

        @media (max-width: 768px) {
            .welcome-container {
                padding: 1.5rem;
                max-height: none;
            }

            .logo h1 {
                font-size: 1.8rem;
            }
            
            .logo i {
                font-size: 3rem;
            }

            .features {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .auth-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="welcome-header">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                <h1>Assignment Submission System</h1>
            </div>
            
            <p class="tagline">
                Streamline your educational workflow with our comprehensive assignment management platform
            </p>
        </div>

        <div class="welcome-content">
            <div class="features">
                <div class="feature">
                    <i class="fas fa-file-alt"></i>
                    <h3>Assignment Management</h3>
                    <p>Create, distribute, and track assignments effortlessly</p>
                </div>
                <div class="feature">
                    <i class="fas fa-users"></i>
                    <h3>User Management</h3>
                    <p>Comprehensive roles and permissions system</p>
                </div>
                <div class="feature">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Analytics</h3>
                    <p>Detailed reports and performance tracking</p>
                </div>
                <div class="feature">
                    <i class="fas fa-mobile-alt"></i>
                    <h3>Mobile Friendly</h3>
                    <p>Access from anywhere, on any device</p>
                </div>
            </div>

            <div class="auth-section">
                <div class="auth-buttons">
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline">
                        <i class="fas fa-user-plus"></i>
                        Register
                    </a>
                </div>

                <div class="admin-link">
                    <p>Are you an administrator? <a href="{{ route('admin.panel') }}">Access Admin Panel</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>