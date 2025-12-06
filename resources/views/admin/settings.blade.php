@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div id="admin-dashboard" class="tab-content active">
    <div class="dashboard-container">
        <div class="page-header">
            <h2>System Settings</h2>
            <div class="header-actions">
                <button type="button" class="btn btn-primary" onclick="saveSettings()">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </div>
        </div>

        <!-- Settings Form -->
        <div class="card">
            <div class="card-header">
                <h3>General Settings</h3>
            </div>
            <div class="card-content">
                <form id="settingsForm" action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="settings-section">
                        <h4>Site Information</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="site_name">Site Name</label>
                                <input type="text" id="site_name" name="site_name" value="Assignment Submission System" required>
                            </div>
                            <div class="form-group">
                                <label for="admin_email">Admin Email</label>
                                <input type="email" id="admin_email" name="admin_email" value="admin@example.com" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="site_description">Site Description</label>
                            <textarea id="site_description" name="site_description" rows="2">A comprehensive assignment submission and management system for educational institutions.</textarea>
                        </div>
                    </div>
                    
                    <div class="settings-section">
                        <h4>System Configuration</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="max_file_size">Max File Size (MB)</label>
                                <input type="number" id="max_file_size" name="max_file_size" value="10" min="1" max="100" required>
                            </div>
                            <div class="form-group">
                                <label for="session_timeout">Session Timeout (minutes)</label>
                                <input type="number" id="session_timeout" name="session_timeout" value="120" min="5" max="1440" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="allowed_file_types">Allowed File Types</label>
                                <input type="text" id="allowed_file_types" name="allowed_file_types" value="pdf,doc,docx,txt,jpg,jpeg,png" required>
                            </div>
                            <div class="form-group">
                                <label for="default_role">Default User Role</label>
                                <select id="default_role" name="default_role" required>
                                    <option value="student" selected>Student</option>
                                    <option value="instructor">Instructor</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="settings-section">
                        <h4>Feature Toggles</h4>
                        <div class="form-row">
                            <div class="form-group checkbox-group">
                                <div class="checkbox-container">
                                    <input type="checkbox" id="maintenance_mode" name="maintenance_mode" value="1">
                                    <label for="maintenance_mode">Maintenance Mode</label>
                                </div>
                                <div class="checkbox-container">
                                    <input type="checkbox" id="allow_registration" name="allow_registration" value="1" checked>
                                    <label for="allow_registration">Allow User Registration</label>
                                </div>
                                <div class="checkbox-container">
                                    <input type="checkbox" id="email_notifications" name="email_notifications" value="1" checked>
                                    <label for="email_notifications">Email Notifications</label>
                                </div>
                                <div class="checkbox-container">
                                    <input type="checkbox" id="auto_grade" name="auto_grade" value="1">
                                    <label for="auto_grade">Auto-Grading (AI)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="resetSettings()">Reset to Defaults</button>
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- System Information -->
        <div class="card">
            <div class="card-header">
                <h3>System Information</h3>
            </div>
            <div class="card-content">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Application Version</div>
                        <div class="info-value">1.0.0</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Laravel Version</div>
                        <div class="info-value">{{ app()->version() }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">PHP Version</div>
                        <div class="info-value">{{ phpversion() }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Database</div>
                        <div class="info-value">MySQL / MariaDB</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Last Backup</div>
                        <div class="info-value">Not available</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Server Time</div>
                        <div class="info-value">{{ now()->format('M d, Y H:i') }}</div>
                    </div>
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

    /* Form Styles */
    .settings-section {
        margin-bottom: 1.5rem;
    }

    .settings-section h4 {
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
        flex-wrap: wrap;
        gap: 1.5rem;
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

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.8rem;
        margin-top: 1.5rem;
    }

    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1rem;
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

        .info-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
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

        .card-content {
            padding: 1rem;
        }

        .checkbox-group {
            flex-direction: column;
            gap: 1rem;
        }

        .form-actions {
            flex-direction: column;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    function saveSettings() {
        // Form will be submitted automatically
        document.getElementById('settingsForm').submit();
    }

    function resetSettings() {
        if (confirm('Are you sure you want to reset all settings to default values?')) {
            // Reset form to default values
            document.getElementById('site_name').value = 'Assignment Submission System';
            document.getElementById('admin_email').value = 'admin@example.com';
            document.getElementById('site_description').value = 'A comprehensive assignment submission and management system for educational institutions.';
            document.getElementById('max_file_size').value = '10';
            document.getElementById('session_timeout').value = '120';
            document.getElementById('allowed_file_types').value = 'pdf,doc,docx,txt,jpg,jpeg,png';
            document.getElementById('default_role').value = 'student';
            document.getElementById('maintenance_mode').checked = false;
            document.getElementById('allow_registration').checked = true;
            document.getElementById('email_notifications').checked = true;
            document.getElementById('auto_grade').checked = false;
        }
    }
</script>
@endsection