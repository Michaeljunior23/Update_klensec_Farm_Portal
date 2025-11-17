<?php
session_start();
if(!isset($_SESSION['user'])) {
    header('Location: ../../index.html');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Klensec Farm</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #2e7d32;
            --light-green: #4caf50;
            --primary-orange: #ff9800;
            --dark-orange: #f57c00;
        }
        
        .dashboard-container {
            padding: 120px 0 50px;
            min-height: 100vh;
            background: #f8f9fa;
        }
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary-green), var(--primary-orange));
            color: white;
            padding: 70px 0 30px 0;
            margin-bottom: 30px;
            margin-top: 80px;
        }
        .dashboard-welcome {
            text-align: center;
            padding: 10px 0;
        }
        .dashboard-welcome h1 {
            font-size: 2.5rem;
            margin-bottom: 8px;
            margin-top: 0;
            padding-top: 0;
            line-height: 1.2;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .stat-card {
            background: rgba(255,255,255,0.2);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            backdrop-filter: blur(10px);
            cursor: pointer;
            transition: transform 0.3s ease;
            border: 1px solid rgba(255,255,255,0.3);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.3);
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            display: block;
        }
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-left: 4px solid var(--primary-green);
            transition: transform 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .dashboard-card h3 {
            color: var(--primary-green);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .btn-logout {
            background-color: #f44336;
        }
        .btn-logout:hover {
            background-color: #d32f2f;
        }
        .task-list {
            margin-top: 15px;
        }
        .task-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .task-priority {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .priority-high { background: #ffcdd2; color: #c62828; }
        .priority-medium { background: #fff3cd; color: #856404; }
        .priority-low { background: #d1ecf1; color: #0c5460; }
        
        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .btn-primary {
            background: var(--primary-orange);
            border: none;
            color: white;
        }
        .btn-primary:hover {
            background: var(--dark-orange);
        }
        
        .profile-upload {
            text-align: center;
            margin: 20px 0;
        }
        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-green);
            margin-bottom: 15px;
        }
        
        .time-tracker {
            background: linear-gradient(135deg, var(--primary-green), var(--light-green));
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin: 15px 0;
            text-align: center;
        }
        
        .performance-metric {
            background: linear-gradient(135deg, var(--primary-orange), var(--dark-orange));
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin: 10px 0;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 15px 0;
        }
        .quick-action {
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: background 0.3s ease;
            border: 1px solid #e9ecef;
        }
        .quick-action:hover {
            background: var(--primary-orange);
            color: white;
        }
        
        /* Enhanced Features */
        .equipment-status {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        .training-modules {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        .payroll-info {
            background: linear-gradient(135deg, #4CAF50, #8BC34A);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        .analytics-access {
            background: linear-gradient(135deg, #FF9800, #FF5722);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        /* Content Sections */
        .content-section {
            display: none;
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .content-section.active {
            display: block;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .section-header h2 {
            color: var(--primary-green);
            margin: 0;
            font-size: 1.8rem;
        }
        
        .back-button {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .data-table th,
        .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .data-table th {
            background-color: var(--primary-green);
            color: white;
            font-weight: 600;
        }
        
        .data-table tr:hover {
            background-color: #f5f5f5;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .btn-edit {
            background: var(--primary-orange);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .btn-delete {
            background: #f44336;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: var(--primary-green);
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }
        
        .stat-card-small {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            border-left: 4px solid var(--primary-orange);
        }
        
        .stat-number-small {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-green);
        }
        
        .equipment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }
        
        .equipment-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e9ecef;
        }
        
        .equipment-status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .status-available { background: #d4edda; color: #155724; }
        .status-maintenance { background: #fff3cd; color: #856404; }
        .status-in-use { background: #cce7ff; color: #004085; }
        
        .training-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }
        
        .training-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 2px solid #e9ecef;
        }
        
        .training-progress {
            height: 10px;
            background: #e9ecef;
            border-radius: 5px;
            margin: 15px 0;
            overflow: hidden;
        }
        
        .progress-bar {
            height: 100%;
            background: var(--primary-green);
            border-radius: 5px;
        }
        
        .payment-methods-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }
        
        .payment-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 2px solid #e9ecef;
        }
        
        .payment-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--primary-green);
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-seedling logo-icon" style="color: var(--primary-green);"></i>
                    <div class="logo-text">
                        <h1>Klensec Farm</h1>
                        <p>Employee Dashboard</p>
                    </div>
                </div>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?> (<?php echo htmlspecialchars($user['employee_id']); ?>)</span>
                    <button class="btn btn-logout" onclick="employeeLogout()">Logout</button>
                </div>
            </div>
        </div>
    </header>

    <div class="dashboard-header">
        <div class="container">
            <div class="dashboard-welcome">
                <h1>Employee Dashboard</h1>
                <p>Department: <?php echo htmlspecialchars($user['department']); ?> | Role: <?php echo htmlspecialchars($user['role']); ?></p>
                
                <div class="stats-grid">
                    <div class="stat-card" onclick="showSection('tasks')">
                        <span class="stat-number">8</span>
                        <span>Tasks Today</span>
                    </div>
                    <div class="stat-card" onclick="showSection('schedule')">
                        <span class="stat-number">42</span>
                        <span>Hours This Week</span>
                    </div>
                    <div class="stat-card" onclick="showSection('reports')">
                        <span class="stat-number">3</span>
                        <span>Pending Reports</span>
                    </div>
                    <div class="stat-card" onclick="showSection('performance')">
                        <span class="stat-number">95%</span>
                        <span>Performance</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container dashboard-container">
        <!-- Main Dashboard -->
        <div class="dashboard-cards" id="mainDashboard">
            <!-- Today's Tasks Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-tasks"></i> Task Management</h3>
                <p>View and update assigned tasks</p>
                <div class="task-list">
                    <div class="task-item">
                        <div>
                            <strong>Harvest Tomatoes</strong><br>
                            <small>Field A - North Section</small>
                        </div>
                        <span class="task-priority priority-high">High</span>
                    </div>
                    <div class="task-item">
                        <div>
                            <strong>Irrigation Check</strong><br>
                            <small>Field B - All Sections</small>
                        </div>
                        <span class="task-priority priority-medium">Medium</span>
                    </div>
                    <div class="task-item">
                        <div>
                            <strong>Equipment Maintenance</strong><br>
                            <small>Tractor #T004</small>
                        </div>
                        <span class="task-priority priority-low">Low</span>
                    </div>
                </div>
                <div class="time-tracker">
                    <h4>Time Tracking</h4>
                    <div style="font-size: 2rem; font-weight: bold;">6.5/8 hrs</div>
                    <small>Today's work hours</small>
                    <button class="btn" style="width: 100%; margin-top: 10px; background: white; color: var(--primary-green);" onclick="clockInOut()">
                        <i class="fas fa-clock"></i> Clock In/Out
                    </button>
                </div>
                <button class="btn btn-primary" style="width: 100%; margin-top: 15px;" onclick="showSection('tasks')">View All Tasks</button>
            </div>
            
            <!-- Work Schedule Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-calendar-check"></i> Work Schedule</h3>
                <p>Access work schedules and shifts</p>
                <div style="margin: 20px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Monday</strong><br>
                        <small>06:00 - 14:00 | Field Operations</small>
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Tuesday</strong><br>
                        <small>06:00 - 14:00 | Irrigation Duty</small>
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Wednesday</strong><br>
                        <small>07:00 - 15:00 | Equipment Maintenance</small>
                    </div>
                </div>
                <div class="performance-metric">
                    <h4>Weekly Performance</h4>
                    <div style="font-size: 2rem; font-weight: bold;">95%</div>
                    <small>Task completion rate</small>
                </div>
                <button class="btn btn-primary" style="width: 100%;" onclick="showSection('schedule')">Full Schedule</button>
            </div>
            
            <!-- Daily Report Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-clipboard-list"></i> Daily Reports</h3>
                <p>Submit activity and progress reports</p>
                <div style="margin: 20px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Pending Reports</strong><br>
                        <small>3 reports need submission</small>
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                        <strong>Last Submission</strong><br>
                        <small>March 17, 2024 - Approved</small>
                    </div>
                </div>
                <div class="quick-actions">
                    <div class="quick-action" onclick="submitDailyReport()">
                        <i class="fas fa-plus"></i><br>
                        <small>New Report</small>
                    </div>
                    <div class="quick-action" onclick="viewPreviousReports()">
                        <i class="fas fa-history"></i><br>
                        <small>History</small>
                    </div>
                    <div class="quick-action" onclick="downloadReportTemplate()">
                        <i class="fas fa-download"></i><br>
                        <small>Template</small>
                    </div>
                    <div class="quick-action" onclick="reportStatistics()">
                        <i class="fas fa-chart-bar"></i><br>
                        <small>Statistics</small>
                    </div>
                </div>
                <button class="btn btn-primary" style="width: 100%; margin-top: 15px;" onclick="showSection('reports')">Manage Reports</button>
            </div>

            <!-- Equipment Management Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-tools"></i> Equipment Management</h3>
                <p>Check equipment availability and status</p>
                <div class="equipment-status">
                    <h4>Equipment Status</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem; font-weight: bold;">12</div>
                            <small>Available</small>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem; font-weight: bold;">2</div>
                            <small>Maintenance</small>
                        </div>
                    </div>
                </div>
                <div style="margin: 15px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Tractor #T004</strong><br>
                        <small>Status: Available</small>
                    </div>
                    <div style="background: #fff3cd; padding: 15px; border-radius: 5px;">
                        <strong>Irrigation System #I007</strong><br>
                        <small>Status: Maintenance Required</small>
                    </div>
                </div>
                <button class="btn btn-primary" style="width: 100%;" onclick="showSection('equipment')">Equipment List</button>
            </div>

            <!-- Profile & Payroll Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-user-tie"></i> Profile & Payroll</h3>
                <p>Your employee profile and payment information</p>
                <div class="profile-upload">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'].'+'.$user['last_name']); ?>&size=120&background=2e7d32&color=ffffff" 
                         alt="Profile Picture" class="profile-image" id="employeeProfileImage">
                    <div>
                        <input type="file" id="employeeProfileUpload" accept="image/*" style="display: none;" onchange="uploadEmployeeProfileImage(this)">
                        <button class="btn" onclick="document.getElementById('employeeProfileUpload').click()" style="background: var(--primary-green); color: white;">
                            <i class="fas fa-camera"></i> Change Photo
                        </button>
                    </div>
                </div>
                <div class="payroll-info">
                    <h4>Payroll Information</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
                        <div style="text-align: center;">
                            <div style="font-size: 1.2rem; font-weight: bold;">₵ 2,450</div>
                            <small>This Month</small>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.2rem; font-weight: bold;">March 30</div>
                            <small>Next Payroll</small>
                        </div>
                    </div>
                </div>
                <div style="margin: 15px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                        <strong>Employee Details</strong><br>
                        <small>ID: <?php echo htmlspecialchars($user['employee_id']); ?></small><br>
                        <small>Department: <?php echo htmlspecialchars($user['department']); ?></small>
                    </div>
                </div>
                <button class="btn btn-primary" style="width: 100%;" onclick="showSection('payroll')">View Payroll</button>
            </div>

            <!-- Training & Development Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-graduation-cap"></i> Training Access</h3>
                <p>Access training materials and courses</p>
                <div class="training-modules">
                    <h4>Available Courses</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
                        <div style="text-align: center;">
                            <div style="font-size: 1.2rem; font-weight: bold;">5</div>
                            <small>New Modules</small>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.2rem; font-weight: bold;">12</div>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
                <div style="margin: 15px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Farm Safety Procedures</strong><br>
                        <small>Status: In Progress</small>
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                        <strong>Advanced Irrigation Techniques</strong><br>
                        <small>Status: Available</small>
                    </div>
                </div>
                <button class="btn btn-primary" style="width: 100%;" onclick="showSection('training')">Training Portal</button>
            </div>

            <!-- Analytics & Monitoring Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-chart-bar"></i> Analytics & Monitoring</h3>
                <p>View detailed business analytics and employee monitoring</p>
                <div class="analytics-access">
                    <h4>Performance Analytics</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
                        <div style="text-align: center;">
                            <div style="font-size: 1.2rem; font-weight: bold;">95%</div>
                            <small>Your Rating</small>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.2rem; font-weight: bold;">88%</div>
                            <small>Team Avg</small>
                        </div>
                    </div>
                </div>
                <div style="margin: 15px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Task Completion Rate</strong><br>
                        <small>This Month: 98%</small>
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                        <strong>Attendance Record</strong><br>
                        <small>Perfect attendance this month</small>
                    </div>
                </div>
                <button class="btn btn-primary" style="width: 100%;" onclick="showSection('analytics')">View Analytics</button>
            </div>

            <!-- Payment Processing Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-credit-card"></i> Payment Processing</h3>
                <p>Manage all payment methods and transactions</p>
                <div style="margin: 20px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Today's Transactions</strong><br>
                        <small>15 payments processed</small>
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                        <strong>Payment Methods</strong><br>
                        <small>Mobile Money, Bank Transfer, Credit Card</small>
                    </div>
                </div>
                <div class="quick-actions">
                    <div class="quick-action" onclick="processPayment()">
                        <i class="fas fa-cash-register"></i><br>
                        <small>Process</small>
                    </div>
                    <div class="quick-action" onclick="viewTransactions()">
                        <i class="fas fa-list"></i><br>
                        <small>Transactions</small>
                    </div>
                    <div class="quick-action" onclick="paymentReports()">
                        <i class="fas fa-chart-pie"></i><br>
                        <small>Reports</small>
                    </div>
                    <div class="quick-action" onclick="refundManagement()">
                        <i class="fas fa-undo"></i><br>
                        <small>Refunds</small>
                    </div>
                </div>
                <button class="btn btn-primary" style="width: 100%; margin-top: 15px;" onclick="showSection('payments')">Payment Center</button>
            </div>
        </div>

        <!-- ========== TASKS SECTION ========== -->
        <div id="tasks" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-tasks"></i> Task Management</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">8</div>
                    <div>Tasks Today</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">5</div>
                    <div>Completed</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">2</div>
                    <div>In Progress</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">1</div>
                    <div>Overdue</div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Your Tasks</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Task ID</th>
                        <th>Task Name</th>
                        <th>Location</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>T001</td>
                        <td>Harvest Tomatoes</td>
                        <td>Field A - North Section</td>
                        <td>2024-03-20</td>
                        <td><span class="task-priority priority-high">High</span></td>
                        <td><span style="color: orange; font-weight: bold;">In Progress</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-edit"><i class="fas fa-check"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>T002</td>
                        <td>Irrigation Check</td>
                        <td>Field B - All Sections</td>
                        <td>2024-03-19</td>
                        <td><span class="task-priority priority-medium">Medium</span></td>
                        <td><span style="color: green; font-weight: bold;">Completed</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>T003</td>
                        <td>Equipment Maintenance</td>
                        <td>Tractor #T004</td>
                        <td>2024-03-25</td>
                        <td><span class="task-priority priority-low">Low</span></td>
                        <td><span style="color: blue; font-weight: bold;">Pending</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-edit"><i class="fas fa-check"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== SCHEDULE SECTION ========== -->
        <div id="schedule" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-calendar-check"></i> Work Schedule</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">42</div>
                    <div>Hours This Week</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">5</div>
                    <div>Days Worked</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">0</div>
                    <div>Days Off</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">95%</div>
                    <div>Attendance</div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Your Schedule</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Date</th>
                        <th>Shift</th>
                        <th>Hours</th>
                        <th>Department</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Monday</td>
                        <td>2024-03-18</td>
                        <td>06:00 - 14:00</td>
                        <td>8</td>
                        <td>Field Operations</td>
                        <td>Field A</td>
                    </tr>
                    <tr>
                        <td>Tuesday</td>
                        <td>2024-03-19</td>
                        <td>06:00 - 14:00</td>
                        <td>8</td>
                        <td>Irrigation Duty</td>
                        <td>Field B</td>
                    </tr>
                    <tr>
                        <td>Wednesday</td>
                        <td>2024-03-20</td>
                        <td>07:00 - 15:00</td>
                        <td>8</td>
                        <td>Equipment Maintenance</td>
                        <td>Maintenance Shed</td>
                    </tr>
                    <tr>
                        <td>Thursday</td>
                        <td>2024-03-21</td>
                        <td>06:00 - 14:00</td>
                        <td>8</td>
                        <td>Field Operations</td>
                        <td>Field C</td>
                    </tr>
                    <tr>
                        <td>Friday</td>
                        <td>2024-03-22</td>
                        <td>06:00 - 14:00</td>
                        <td>8</td>
                        <td>Harvesting</td>
                        <td>Field A</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== REPORTS SECTION ========== -->
        <div id="reports" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-clipboard-list"></i> Daily Reports</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">3</div>
                    <div>Pending Reports</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">12</div>
                    <div>Submitted This Month</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">10</div>
                    <div>Approved</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">2</div>
                    <div>Needs Revision</div>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 25px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Submit New Report</h3>
                <div class="form-group">
                    <label>Report Date</label>
                    <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>Work Summary</label>
                    <textarea class="form-control" rows="4" placeholder="Describe your work activities..."></textarea>
                </div>
                <div class="form-group">
                    <label>Tasks Completed</label>
                    <textarea class="form-control" rows="3" placeholder="List completed tasks..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Hours Worked</label>
                        <input type="number" class="form-control" placeholder="8">
                    </div>
                    <div class="form-group">
                        <label>Field/Location</label>
                        <select class="form-control">
                            <option>Field A</option>
                            <option>Field B</option>
                            <option>Field C</option>
                            <option>Maintenance Shed</option>
                        </select>
                    </div>
                </div>
                <button class="btn-primary" style="background: var(--primary-green);">
                    <i class="fas fa-paper-plane"></i> Submit Report
                </button>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Recent Reports</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Hours</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>R001</td>
                        <td>2024-03-17</td>
                        <td><span style="color: green; font-weight: bold;">Approved</span></td>
                        <td>8</td>
                        <td>Field A</td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-download"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>R002</td>
                        <td>2024-03-16</td>
                        <td><span style="color: orange; font-weight: bold;">Pending</span></td>
                        <td>7.5</td>
                        <td>Field B</td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>R003</td>
                        <td>2024-03-15</td>
                        <td><span style="color: red; font-weight: bold;">Needs Revision</span></td>
                        <td>8</td>
                        <td>Maintenance Shed</td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== EQUIPMENT SECTION ========== -->
        <div id="equipment" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-tools"></i> Equipment Management</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">12</div>
                    <div>Available</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">2</div>
                    <div>Maintenance</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">5</div>
                    <div>In Use</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">19</div>
                    <div>Total</div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Equipment List</h3>
            <div class="equipment-grid">
                <div class="equipment-item">
                    <i class="fas fa-tractor" style="color: var(--primary-green); font-size: 2.5rem;"></i>
                    <div><strong>Tractor #T001</strong></div>
                    <div>Model: John Deere 5075E</div>
                    <div class="equipment-status-badge status-available">Available</div>
                    <button class="btn-primary" style="margin-top: 10px; padding: 8px;">
                        <i class="fas fa-calendar-check"></i> Reserve
                    </button>
                </div>
                <div class="equipment-item">
                    <i class="fas fa-tractor" style="color: var(--primary-green); font-size: 2.5rem;"></i>
                    <div><strong>Tractor #T004</strong></div>
                    <div>Model: Kubota M7060</div>
                    <div class="equipment-status-badge status-in-use">In Use</div>
                    <button class="btn-primary" style="margin-top: 10px; padding: 8px;" disabled>
                        <i class="fas fa-clock"></i> Check Back
                    </button>
                </div>
                <div class="equipment-item">
                    <i class="fas fa-tint" style="color: #2196F3; font-size: 2.5rem;"></i>
                    <div><strong>Irrigation System #I007</strong></div>
                    <div>Type: Center Pivot</div>
                    <div class="equipment-status-badge status-maintenance">Maintenance</div>
                    <button class="btn-primary" style="margin-top: 10px; padding: 8px;" disabled>
                        <i class="fas fa-wrench"></i> Under Repair
                    </button>
                </div>
                <div class="equipment-item">
                    <i class="fas fa-truck-pickup" style="color: #795548; font-size: 2.5rem;"></i>
                    <div><strong>Utility Vehicle #U002</strong></div>
                    <div>Model: Polaris Ranger</div>
                    <div class="equipment-status-badge status-available">Available</div>
                    <button class="btn-primary" style="margin-top: 10px; padding: 8px;">
                        <i class="fas fa-calendar-check"></i> Reserve
                    </button>
                </div>
            </div>
        </div>

        <!-- ========== PAYROLL SECTION ========== -->
        <div id="payroll" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-user-tie"></i> Payroll Information</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">₵ 2,450</div>
                    <div>This Month</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">₵ 4,850</div>
                    <div>Last Month</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">₵ 28,500</div>
                    <div>Year to Date</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">March 30</div>
                    <div>Next Payroll</div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Payroll History</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Gross Pay</th>
                        <th>Deductions</th>
                        <th>Net Pay</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>March 2024</td>
                        <td>₵ 2,650</td>
                        <td>₵ 200</td>
                        <td>₵ 2,450</td>
                        <td>2024-03-30</td>
                        <td><span style="color: blue; font-weight: bold;">Pending</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>February 2024</td>
                        <td>₵ 5,050</td>
                        <td>₵ 200</td>
                        <td>₵ 4,850</td>
                        <td>2024-02-28</td>
                        <td><span style="color: green; font-weight: bold;">Paid</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-download"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>January 2024</td>
                        <td>₵ 5,050</td>
                        <td>₵ 200</td>
                        <td>₵ 4,850</td>
                        <td>2024-01-31</td>
                        <td><span style="color: green; font-weight: bold;">Paid</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-download"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 25px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Payment Method</h3>
                <div class="payment-methods-grid">
                    <div class="payment-card">
                        <div class="payment-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <h3>Bank Transfer</h3>
                        <p>Direct deposit to your bank account</p>
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
                            <strong>Ghana Commercial Bank</strong><br>
                            <small>Account: •••• 3210</small>
                        </div>
                        <button class="btn-primary" style="width: auto; padding: 8px 15px;">
                            <i class="fas fa-edit"></i> Update
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== TRAINING SECTION ========== -->
        <div id="training" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-graduation-cap"></i> Training Portal</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">5</div>
                    <div>New Modules</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">12</div>
                    <div>Completed</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">3</div>
                    <div>In Progress</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">20</div>
                    <div>Total Available</div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Available Training Modules</h3>
            <div class="training-grid">
                <div class="training-card">
                    <h4>Farm Safety Procedures</h4>
                    <p>Learn essential safety protocols for farm operations</p>
                    <div class="training-progress">
                        <div class="progress-bar" style="width: 65%"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin: 15px 0;">
                        <span>65% Complete</span>
                        <span>Estimated: 2 hrs</span>
                    </div>
                    <button class="btn-primary" style="width: 100%;">
                        <i class="fas fa-play-circle"></i> Continue
                    </button>
                </div>
                <div class="training-card">
                    <h4>Advanced Irrigation Techniques</h4>
                    <p>Master efficient water management for crops</p>
                    <div class="training-progress">
                        <div class="progress-bar" style="width: 0%"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin: 15px 0;">
                        <span>Not Started</span>
                        <span>Estimated: 3 hrs</span>
                    </div>
                    <button class="btn-primary" style="width: 100%;">
                        <i class="fas fa-play-circle"></i> Start
                    </button>
                </div>
                <div class="training-card">
                    <h4>Equipment Maintenance Basics</h4>
                    <p>Learn to perform basic maintenance on farm equipment</p>
                    <div class="training-progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin: 15px 0;">
                        <span>Completed</span>
                        <span>Certificate Available</span>
                    </div>
                    <button class="btn-primary" style="width: 100%;">
                        <i class="fas fa-download"></i> Download Certificate
                    </button>
                </div>
            </div>
        </div>

        <!-- ========== ANALYTICS SECTION ========== -->
        <div id="analytics" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-chart-bar"></i> Analytics & Monitoring</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">95%</div>
                    <div>Your Rating</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">88%</div>
                    <div>Team Average</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">98%</div>
                    <div>Task Completion</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">100%</div>
                    <div>Attendance</div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 25px 0;">
                <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                    <h4 style="color: var(--primary-green);">Performance Trend</h4>
                    <div style="height: 200px; background: #e9ecef; border-radius: 5px; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                        Performance Chart
                    </div>
                </div>
                <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                    <h4 style="color: var(--primary-green);">Task Completion</h4>
                    <div style="height: 200px; background: #e9ecef; border-radius: 5px; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                        Completion Rate Chart
                    </div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Monthly Performance</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Tasks Completed</th>
                        <th>Attendance</th>
                        <th>Quality Rating</th>
                        <th>Overall Score</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>March 2024</td>
                        <td>42/45 (93%)</td>
                        <td>100%</td>
                        <td>4.8/5</td>
                        <td>95%</td>
                    </tr>
                    <tr>
                        <td>February 2024</td>
                        <td>38/40 (95%)</td>
                        <td>100%</td>
                        <td>4.7/5</td>
                        <td>93%</td>
                    </tr>
                    <tr>
                        <td>January 2024</td>
                        <td>35/38 (92%)</td>
                        <td>95%</td>
                        <td>4.6/5</td>
                        <td>90%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== PAYMENTS SECTION ========== -->
        <div id="payments" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-credit-card"></i> Payment Center</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">15</div>
                    <div>Today's Transactions</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">₵ 2,850</div>
                    <div>Today's Revenue</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">3</div>
                    <div>Pending Refunds</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">98%</div>
                    <div>Success Rate</div>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 25px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Process New Payment</h3>
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" class="form-control" placeholder="Enter customer name">
                </div>
                <div class="form-group">
                    <label>Order Amount</label>
                    <input type="text" class="form-control" placeholder="₵ 0.00">
                </div>
                <div class="form-group">
                    <label>Payment Method</label>
                    <select class="form-control">
                        <option>Mobile Money</option>
                        <option>Credit Card</option>
                        <option>Bank Transfer</option>
                        <option>Cash</option>
                    </select>
                </div>
                <button class="btn-primary" style="background: var(--primary-green);">
                    <i class="fas fa-cash-register"></i> Process Payment
                </button>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Recent Transactions</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>TXN001</td>
                        <td>Kwame Asante</td>
                        <td>₵ 156.75</td>
                        <td>Mobile Money</td>
                        <td>2024-03-18</td>
                        <td><span style="color: green; font-weight: bold;">Completed</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-receipt"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>TXN002</td>
                        <td>Ama Serwaa</td>
                        <td>₵ 89.50</td>
                        <td>Credit Card</td>
                        <td>2024-03-18</td>
                        <td><span style="color: green; font-weight: bold;">Completed</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-receipt"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>TXN003</td>
                        <td>Kofi Mensah</td>
                        <td>₵ 245.00</td>
                        <td>Bank Transfer</td>
                        <td>2024-03-17</td>
                        <td><span style="color: orange; font-weight: bold;">Pending</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-check"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    <script>
    // Navigation Functions
    function showSection(sectionId) {
        // Hide all content sections
        const sections = document.querySelectorAll('.content-section');
        sections.forEach(section => {
            section.classList.remove('active');
        });
        
        // Hide main dashboard
        document.getElementById('mainDashboard').style.display = 'none';
        
        // Show selected section
        const selectedSection = document.getElementById(sectionId);
        if (selectedSection) {
            selectedSection.classList.add('active');
        }
    }
    
    function showMainDashboard() {
        // Hide all content sections
        const sections = document.querySelectorAll('.content-section');
        sections.forEach(section => {
            section.classList.remove('active');
        });
        
        // Show main dashboard
        document.getElementById('mainDashboard').style.display = 'grid';
    }
    
    function employeeLogout() {
        if (confirm('Are you sure you want to logout?')) {
            window.location.href = '../../index.html';
        }
    }
    
    function uploadEmployeeProfileImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('employeeProfileImage').src = e.target.result;
                alert('Profile picture updated successfully!');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function clockInOut() {
        alert('Clock in/out functionality would be implemented here');
    }
    
    function submitDailyReport() {
        showSection('reports');
    }
    
    function viewPreviousReports() {
        showSection('reports');
    }
    
    function downloadReportTemplate() {
        alert('Downloading report template');
    }
    
    function reportStatistics() {
        showSection('analytics');
    }
    
    function processPayment() {
        showSection('payments');
    }
    
    function viewTransactions() {
        showSection('payments');
    }
    
    function paymentReports() {
        showSection('payments');
    }
    
    function refundManagement() {
        showSection('payments');
    }

    // Initialize employee dashboard
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Employee Dashboard Loaded');
        // Load employee-specific data here
    });
    </script>
</body>
</html>