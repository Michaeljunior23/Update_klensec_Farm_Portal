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
    <title>Admin Dashboard - Klensec Farm</title>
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
            padding: 80px 0 40px 0;
            margin-bottom: 30px;
            margin-top: 80px;
        }
        
        .dashboard-welcome {
            text-align: center;
            padding: 20px 0;
        }
        
        .dashboard-welcome h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .stat-card {
            background: rgba(255,255,255,0.2);
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            cursor: pointer;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            display: block;
        }
        
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 5px solid var(--primary-green);
            transition: transform 0.3s ease;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        
        .dashboard-card h3 {
            color: var(--primary-green);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.4rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn-logout {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .btn-logout:hover {
            background-color: #d32f2f;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 15px 0;
        }
        
        .quick-action {
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            border: 1px solid #e9ecef;
            transition: background 0.3s ease;
        }
        
        .quick-action:hover {
            background: var(--primary-orange);
            color: white;
        }
        
        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        
        .btn-primary {
            background: var(--primary-orange);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            width: 100%;
            margin-top: 15px;
        }
        
        .btn-primary:hover {
            background: var(--dark-orange);
        }
        
        .profile-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .profile-image {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary-green);
        }
        
        .upload-btn {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .upload-btn:hover {
            background: var(--light-green);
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
        
        .payment-methods {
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
        
        .payment-amount {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-green);
            margin: 15px 0;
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
        
        .payment-form-section {
            display: none;
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin: 20px 0;
        }
        
        .payment-form-section.active {
            display: block;
        }
        
        .tab-buttons {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }
        
        .tab-button {
            padding: 10px 20px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .tab-button.active {
            background: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-seedling" style="color: var(--primary-green); font-size: 1.5rem;"></i>
                    <div class="logo-text">
                        <h1 style="margin: 0; font-size: 1.5rem;">Klensec Farm</h1>
                        <p style="margin: 0; font-size: 0.9rem;">Admin Dashboard</p>
                    </div>
                </div>
                <div class="user-info">
                    <div class="profile-section">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'].'+'.$user['last_name']); ?>&size=45&background=2e7d32&color=ffffff" 
                             alt="Profile Picture" class="profile-image" id="adminProfileImage">
                        <div>
                            <span style="font-weight: 600;">Welcome, <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></span>
                            <br>
                            <input type="file" id="adminProfileUpload" accept="image/*" style="display: none;" onchange="uploadAdminProfileImage(this)">
                            <button class="upload-btn" onclick="document.getElementById('adminProfileUpload').click()">
                                <i class="fas fa-camera"></i> Change Photo
                            </button>
                        </div>
                    </div>
                    <button class="btn-logout" onclick="adminLogout()">Logout</button>
                </div>
            </div>
        </div>
    </header>

    <div class="dashboard-header">
        <div class="container">
            <div class="dashboard-welcome">
                <h1>Admin Dashboard</h1>
                <p style="font-size: 1.2rem; opacity: 0.9;">Complete System Management & Control</p>
                
                <div class="stats-grid">
                    <div class="stat-card" onclick="showSection('user-management')">
                        <span class="stat-number">1,247</span>
                        <span>Total Clients</span>
                    </div>
                    <div class="stat-card" onclick="showSection('employee-management')">
                        <span class="stat-number">58</span>
                        <span>Employees</span>
                    </div>
                    <div class="stat-card" onclick="showSection('order-management')">
                        <span class="stat-number">542</span>
                        <span>Active Orders</span>
                    </div>
                    <div class="stat-card" onclick="showSection('financial-dashboard')">
                        <span class="stat-number">₵ 84,520</span>
                        <span>Total Revenue</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container dashboard-container">
        <!-- Main Dashboard -->
        <div class="dashboard-cards" id="mainDashboard">
            <!-- User Management -->
            <div class="dashboard-card">
                <h3><i class="fas fa-users-cog"></i> User Management</h3>
                <p>Manage clients, employees, and admin accounts</p>
                <div class="quick-actions">
                    <div class="quick-action" onclick="showAddUserForm()">
                        <i class="fas fa-user-plus"></i><br>
                        <small>Add User</small>
                    </div>
                    <div class="quick-action" onclick="showSection('user-management')">
                        <i class="fas fa-users"></i><br>
                        <small>View All</small>
                    </div>
                </div>
                <button class="btn-primary" onclick="showSection('user-management')">
                    Manage Users
                </button>
            </div>

            <!-- Financial Dashboard -->
            <div class="dashboard-card">
                <h3><i class="fas fa-chart-line"></i> Financial Dashboard</h3>
                <p>View revenue, payments, and financial reports</p>
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <strong>This Month: ₵ 24,580</strong><br>
                    <small>Last Month: ₵ 18,420</small>
                </div>
                <button class="btn-primary" onclick="showSection('financial-dashboard')">
                    Financial Dashboard
                </button>
            </div>

            <!-- Payment Center -->
            <div class="dashboard-card">
                <h3><i class="fas fa-credit-card"></i> Payment Center</h3>
                <p>Process payments via Bank, Visa, and Mobile Money</p>
                <div style="background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <strong>Today's Transactions: ₵ 5,120</strong><br>
                    <small>95 transactions processed</small>
                </div>
                <button class="btn-primary" onclick="showSection('payment-center')">
                    Payment Center
                </button>
            </div>

            <!-- Inventory Management -->
            <div class="dashboard-card">
                <h3><i class="fas fa-boxes"></i> Inventory Management</h3>
                <p>Manage products, stock levels, and categories</p>
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <strong>156 Products</strong><br>
                    <small>8 items need restocking</small>
                </div>
                <button class="btn-primary" onclick="showSection('inventory-management')">
                    Manage Inventory
                </button>
            </div>

            <!-- Order Management -->
            <div class="dashboard-card">
                <h3><i class="fas fa-shopping-cart"></i> Order Management</h3>
                <p>View and manage all customer orders</p>
                <div class="quick-actions">
                    <div class="quick-action" onclick="showSection('order-management')">
                        <i class="fas fa-clock"></i><br>
                        <small>Pending (12)</small>
                    </div>
                    <div class="quick-action" onclick="showSection('order-management')">
                        <i class="fas fa-cog"></i><br>
                        <small>Processing (25)</small>
                    </div>
                </div>
                <button class="btn-primary" onclick="showSection('order-management')">
                    Manage Orders
                </button>
            </div>

            <!-- System Settings -->
            <div class="dashboard-card">
                <h3><i class="fas fa-cogs"></i> System Settings</h3>
                <p>Configure payment methods and system preferences</p>
                <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <strong>System Status: Optimal</strong><br>
                    <small>All services running normally</small>
                </div>
                <button class="btn-primary" onclick="showSection('system-settings')">
                    System Settings
                </button>
            </div>

            <!-- Employee Dashboard -->
            <div class="dashboard-card">
                <h3><i class="fas fa-user-tie"></i> Employee Dashboard</h3>
                <p>Monitor employee performance and activities</p>
                <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <strong>42 Employees Active</strong><br>
                    <small>95% average performance</small>
                </div>
                <button class="btn-primary" onclick="showSection('employee-dashboard')">
                    Employee Dashboard
                </button>
            </div>

            <!-- Analytics Dashboard -->
            <div class="dashboard-card">
                <h3><i class="fas fa-chart-bar"></i> Analytics Dashboard</h3>
                <p>View detailed business analytics and reports</p>
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <strong>Revenue Growth: +25%</strong><br>
                    <small>Customer Growth: +18%</small>
                </div>
                <button class="btn-primary" onclick="showSection('analytics-dashboard')">
                    Analytics Dashboard
                </button>
            </div>
        </div>

        <!-- ========== PAYMENT CENTER SECTION ========== -->
        <div id="payment-center" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-credit-card"></i> Payment Center</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">₵ 5,120</div>
                    <div>Today's Total</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">95</div>
                    <div>Transactions</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">98.5%</div>
                    <div>Success Rate</div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Choose Payment Method</h3>
            
            <div class="tab-buttons">
                <button class="tab-button active" onclick="showPaymentForm('bank')">Bank Transfer</button>
                <button class="tab-button" onclick="showPaymentForm('visa')">Visa/MasterCard</button>
                <button class="tab-button" onclick="showPaymentForm('mobile')">Mobile Money</button>
            </div>

            <!-- Bank Transfer Form -->
            <div id="bank-form" class="payment-form-section active">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">
                    <i class="fas fa-university"></i> Bank Transfer Payment
                </h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Amount (₵)</label>
                        <input type="number" class="form-control" placeholder="0.00" step="0.01" id="bank-amount">
                    </div>
                    <div class="form-group">
                        <label>Bank Name</label>
                        <select class="form-control" id="bank-name">
                            <option>Select Bank</option>
                            <option>Ghana Commercial Bank</option>
                            <option>Ecobank Ghana</option>
                            <option>Standard Chartered</option>
                            <option>Barclays Bank</option>
                            <option>Agricultural Development Bank</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Account Number</label>
                        <input type="text" class="form-control" placeholder="Enter account number" id="bank-account">
                    </div>
                    <div class="form-group">
                        <label>Account Holder Name</label>
                        <input type="text" class="form-control" placeholder="Enter account holder name" id="bank-holder">
                    </div>
                </div>
                <button class="btn-primary" onclick="processBankPayment()">
                    <i class="fas fa-paper-plane"></i> Process Bank Transfer
                </button>
            </div>

            <!-- Visa/MasterCard Form -->
            <div id="visa-form" class="payment-form-section">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">
                    <i class="fab fa-cc-visa"></i> Card Payment
                </h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Amount (₵)</label>
                        <input type="number" class="form-control" placeholder="0.00" step="0.01" id="card-amount">
                    </div>
                    <div class="form-group">
                        <label>Card Type</label>
                        <select class="form-control" id="card-type">
                            <option>Visa</option>
                            <option>MasterCard</option>
                            <option>American Express</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" class="form-control" placeholder="1234 5678 9012 3456" id="card-number">
                    </div>
                    <div class="form-group">
                        <label>Expiry Date</label>
                        <input type="text" class="form-control" placeholder="MM/YY" id="card-expiry">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Card Holder Name</label>
                        <input type="text" class="form-control" placeholder="Enter card holder name" id="card-holder">
                    </div>
                    <div class="form-group">
                        <label>CVV</label>
                        <input type="text" class="form-control" placeholder="123" id="card-cvv">
                    </div>
                </div>
                <button class="btn-primary" onclick="processCardPayment()">
                    <i class="fas fa-credit-card"></i> Process Card Payment
                </button>
            </div>

            <!-- Mobile Money Form -->
            <div id="mobile-form" class="payment-form-section">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">
                    <i class="fas fa-mobile-alt"></i> Mobile Money Payment
                </h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Amount (₵)</label>
                        <input type="number" class="form-control" placeholder="0.00" step="0.01" id="mobile-amount">
                    </div>
                    <div class="form-group">
                        <label>Mobile Network</label>
                        <select class="form-control" id="mobile-network">
                            <option>MTN Mobile Money</option>
                            <option>Vodafone Cash</option>
                            <option>AirtelTigo Money</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="text" class="form-control" placeholder="020 123 4567" id="mobile-number">
                    </div>
                    <div class="form-group">
                        <label>Account Name</label>
                        <input type="text" class="form-control" placeholder="Enter account name" id="mobile-name">
                    </div>
                </div>
                <button class="btn-primary" onclick="processMobilePayment()">
                    <i class="fas fa-mobile"></i> Process Mobile Payment
                </button>
            </div>

            <!-- Recent Transactions -->
            <h3 style="color: var(--primary-green); margin: 30px 0 15px 0;">Recent Transactions</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>TXN001</td>
                        <td>John Client</td>
                        <td>₵ 156.75</td>
                        <td>Mobile Money</td>
                        <td><span style="color: green; font-weight: bold;">Completed</span></td>
                        <td>2024-03-18</td>
                    </tr>
                    <tr>
                        <td>TXN002</td>
                        <td>Jane Customer</td>
                        <td>₵ 89.50</td>
                        <td>Bank Transfer</td>
                        <td><span style="color: green; font-weight: bold;">Completed</span></td>
                        <td>2024-03-17</td>
                    </tr>
                    <tr>
                        <td>TXN003</td>
                        <td>Mike Buyer</td>
                        <td>₵ 245.30</td>
                        <td>Credit Card</td>
                        <td><span style="color: orange; font-weight: bold;">Pending</span></td>
                        <td>2024-03-16</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== USER MANAGEMENT SECTION ========== -->
        <div id="user-management" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-users-cog"></i> User Management</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">1,247</div>
                    <div>Total Clients</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">58</div>
                    <div>Employees</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">5</div>
                    <div>Admins</div>
                </div>
            </div>

            <!-- Add User Form -->
            <div id="add-user-form" style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 20px 0; display: none;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Add New User</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" class="form-control" id="user-firstname" placeholder="Enter first name">
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" class="form-control" id="user-lastname" placeholder="Enter last name">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" class="form-control" id="user-email" placeholder="Enter email address">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" class="form-control" id="user-phone" placeholder="Enter phone number">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>User Role</label>
                        <select class="form-control" id="user-role">
                            <option>Client</option>
                            <option>Employee</option>
                            <option>Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" id="user-password" placeholder="Enter password">
                    </div>
                </div>
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button class="btn-primary" style="width: auto; background: var(--primary-green);" onclick="saveNewUser()">
                        <i class="fas fa-save"></i> Save User
                    </button>
                    <button class="btn-primary" style="width: auto; background: #6c757d;" onclick="hideAddUserForm()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; margin: 25px 0;">
                <button class="btn-primary" style="width: auto; margin: 0;" onclick="showAddUserForm()">
                    <i class="fas fa-user-plus"></i> Add New User
                </button>
                <div style="display: flex; gap: 10px;">
                    <input type="text" class="form-control" placeholder="Search users..." style="width: 250px;" id="user-search">
                    <button class="btn-primary" style="width: auto; margin: 0;" onclick="searchUsers()">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>USR001</td>
                        <td>John Doe</td>
                        <td>john@example.com</td>
                        <td>Client</td>
                        <td><span style="color: green; font-weight: bold;">Active</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>EMP023</td>
                        <td>Jane Smith</td>
                        <td>jane@klensecfarm.com</td>
                        <td>Employee</td>
                        <td><span style="color: green; font-weight: bold;">Active</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== FINANCIAL DASHBOARD SECTION ========== -->
        <div id="financial-dashboard" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-chart-line"></i> Financial Dashboard</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">₵ 84,520</div>
                    <div>Total Revenue</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">₵ 24,580</div>
                    <div>This Month</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">+25%</div>
                    <div>Growth Rate</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">542</div>
                    <div>Transactions</div>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 25px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Revenue Overview</h3>
                <div style="text-align: center; padding: 20px;">
                    <p>Revenue chart visualization would be displayed here</p>
                    <div style="height: 200px; background: linear-gradient(180deg, #e8f5e8, #c8e6c9); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <span style="color: var(--primary-green); font-weight: bold;">Revenue Chart Area</span>
                    </div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Recent Financial Transactions</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2024-03-18</td>
                        <td>Product Sales - Order #001</td>
                        <td>₵ 156.75</td>
                        <td>Income</td>
                        <td><span style="color: green; font-weight: bold;">Completed</span></td>
                    </tr>
                    <tr>
                        <td>2024-03-17</td>
                        <td>Equipment Purchase</td>
                        <td>₵ 2,450.00</td>
                        <td>Expense</td>
                        <td><span style="color: green; font-weight: bold;">Completed</span></td>
                    </tr>
                    <tr>
                        <td>2024-03-16</td>
                        <td>Product Sales - Order #002</td>
                        <td>₵ 89.50</td>
                        <td>Income</td>
                        <td><span style="color: green; font-weight: bold;">Completed</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== INVENTORY MANAGEMENT SECTION ========== -->
        <div id="inventory-management" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-boxes"></i> Inventory Management</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">156</div>
                    <div>Total Products</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">8</div>
                    <div>Low Stock</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">12</div>
                    <div>Categories</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">₵ 45,230</div>
                    <div>Inventory Value</div>
                </div>
            </div>

            <!-- Add Product Form -->
            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 20px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Add New Product</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" class="form-control" placeholder="Enter product name">
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control">
                            <option>Vegetables</option>
                            <option>Fruits</option>
                            <option>Dairy</option>
                            <option>Grains</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Price (₵)</label>
                        <input type="number" class="form-control" placeholder="0.00" step="0.01">
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" class="form-control" placeholder="Enter quantity">
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea class="form-control" rows="3" placeholder="Enter product description"></textarea>
                </div>
                <button class="btn-primary" style="background: var(--primary-green);">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Product Inventory</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>PROD001</td>
                        <td>Organic Carrots</td>
                        <td>Vegetables</td>
                        <td>₵ 8.75/kg</td>
                        <td>45 kg</td>
                        <td><span style="color: green; font-weight: bold;">In Stock</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>PROD002</td>
                        <td>Fresh Apples</td>
                        <td>Fruits</td>
                        <td>₵ 12.50/kg</td>
                        <td>32 kg</td>
                        <td><span style="color: green; font-weight: bold;">In Stock</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>PROD003</td>
                        <td>Organic Milk</td>
                        <td>Dairy</td>
                        <td>₵ 12.00/liter</td>
                        <td>5 liters</td>
                        <td><span style="color: orange; font-weight: bold;">Low Stock</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== ORDER MANAGEMENT SECTION ========== -->
        <div id="order-management" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-shopping-cart"></i> Order Management</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">542</div>
                    <div>Total Orders</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">12</div>
                    <div>Pending</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">25</div>
                    <div>Processing</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">495</div>
                    <div>Completed</div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Recent Orders</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>ORD001</td>
                        <td>John Client</td>
                        <td>₵ 156.75</td>
                        <td><span style="color: orange; font-weight: bold;">Processing</span></td>
                        <td>2024-03-18</td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>ORD002</td>
                        <td>Jane Customer</td>
                        <td>₵ 89.50</td>
                        <td><span style="color: blue; font-weight: bold;">Shipped</span></td>
                        <td>2024-03-17</td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>ORD003</td>
                        <td>Mike Buyer</td>
                        <td>₵ 245.30</td>
                        <td><span style="color: green; font-weight: bold;">Delivered</span></td>
                        <td>2024-03-16</td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== SYSTEM SETTINGS SECTION ========== -->
        <div id="system-settings" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-cogs"></i> System Settings</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 20px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">General Settings</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Site Name</label>
                        <input type="text" class="form-control" value="Klensec Farm">
                    </div>
                    <div class="form-group">
                        <label>Admin Email</label>
                        <input type="email" class="form-control" value="admin@klensecfarm.com">
                    </div>
                </div>
                <div class="form-group">
                    <label>Site Description</label>
                    <textarea class="form-control" rows="3">Premium organic farm products delivered fresh to your doorstep</textarea>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 20px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Payment Settings</h3>
                <div class="form-group">
                    <label>Enabled Payment Methods</label>
                    <div>
                        <label style="display: block; margin-bottom: 10px;">
                            <input type="checkbox" checked> Mobile Money
                        </label>
                        <label style="display: block; margin-bottom: 10px;">
                            <input type="checkbox" checked> Bank Transfer
                        </label>
                        <label style="display: block; margin-bottom: 10px;">
                            <input type="checkbox" checked> Credit/Debit Card
                        </label>
                    </div>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 20px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Notification Settings</h3>
                <div class="form-group">
                    <label>Email Notifications</label>
                    <div>
                        <label style="display: block; margin-bottom: 10px;">
                            <input type="checkbox" checked> New Orders
                        </label>
                        <label style="display: block; margin-bottom: 10px;">
                            <input type="checkbox" checked> Low Stock Alerts
                        </label>
                        <label style="display: block; margin-bottom: 10px;">
                            <input type="checkbox" checked> System Updates
                        </label>
                    </div>
                </div>
            </div>

            <button class="btn-primary" style="background: var(--primary-green);">
                <i class="fas fa-save"></i> Save Settings
            </button>
        </div>

        <!-- ========== EMPLOYEE DASHBOARD SECTION ========== -->
        <div id="employee-dashboard" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-user-tie"></i> Employee Dashboard</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">58</div>
                    <div>Total Employees</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">42</div>
                    <div>Active Today</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">95%</div>
                    <div>Avg Performance</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">88%</div>
                    <div>Attendance</div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Employee List</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Role</th>
                        <th>Performance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>EMP001</td>
                        <td>John Farmer</td>
                        <td>Field Operations</td>
                        <td>Farm Worker</td>
                        <td>98%</td>
                        <td><span style="color: green; font-weight: bold;">Active</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-chart-line"></i></button>
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>EMP002</td>
                        <td>Jane Harvester</td>
                        <td>Harvesting</td>
                        <td>Team Lead</td>
                        <td>95%</td>
                        <td><span style="color: green; font-weight: bold;">Active</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-chart-line"></i></button>
                            <button class="btn-edit"><i class="fas fa-edit"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== ANALYTICS DASHBOARD SECTION ========== -->
        <div id="analytics-dashboard" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-chart-bar"></i> Analytics Dashboard</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">+25%</div>
                    <div>Revenue Growth</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">+18%</div>
                    <div>Customer Growth</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">95%</div>
                    <div>Performance</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">88%</div>
                    <div>Satisfaction</div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 25px 0;">
                <div style="background: #f8f9fa; padding: 20px; border-radius: 12px;">
                    <h4 style="color: var(--primary-green);">Sales Performance</h4>
                    <p>Monthly sales trends and analysis</p>
                    <div style="height: 150px; background: #e8f5e8; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <span>Sales Chart</span>
                    </div>
                </div>
                <div style="background: #f8f9fa; padding: 20px; border-radius: 12px;">
                    <h4 style="color: var(--primary-green);">Customer Analytics</h4>
                    <p>Customer behavior and preferences</p>
                    <div style="height: 150px; background: #e3f2fd; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <span>Customer Chart</span>
                    </div>
                </div>
                <div style="background: #f8f9fa; padding: 20px; border-radius: 12px;">
                    <h4 style="color: var(--primary-green);">Employee Performance</h4>
                    <p>Team productivity and metrics</p>
                    <div style="height: 150px; background: #fff3cd; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <span>Performance Chart</span>
                    </div>
                </div>
                <div style="background: #f8f9fa; padding: 20px; border-radius: 12px;">
                    <h4 style="color: var(--primary-green);">Inventory Analytics</h4>
                    <p>Stock movement and trends</p>
                    <div style="height: 150px; background: #fce4ec; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <span>Inventory Chart</span>
                    </div>
                </div>
            </div>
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
    
    // Profile Picture Upload
    function uploadAdminProfileImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('adminProfileImage').src = e.target.result;
                alert('Profile picture updated successfully!');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Payment Center Functions
    function showPaymentForm(type) {
        // Hide all payment forms
        document.getElementById('bank-form').classList.remove('active');
        document.getElementById('visa-form').classList.remove('active');
        document.getElementById('mobile-form').classList.remove('active');
        
        // Remove active class from all tabs
        const tabs = document.querySelectorAll('.tab-button');
        tabs.forEach(tab => tab.classList.remove('active'));
        
        // Show selected form and activate tab
        document.getElementById(type + '-form').classList.add('active');
        event.target.classList.add('active');
    }
    
    function processBankPayment() {
        const amount = document.getElementById('bank-amount').value;
        const bank = document.getElementById('bank-name').value;
        const account = document.getElementById('bank-account').value;
        
        if (amount && bank !== 'Select Bank' && account) {
            alert(`Bank transfer of ₵${amount} to ${bank} account ${account} processed successfully!`);
        } else {
            alert('Please fill in all bank transfer details.');
        }
    }
    
    function processCardPayment() {
        const amount = document.getElementById('card-amount').value;
        const cardNumber = document.getElementById('card-number').value;
        
        if (amount && cardNumber) {
            alert(`Card payment of ₵${amount} processed successfully!`);
        } else {
            alert('Please fill in all card payment details.');
        }
    }
    
    function processMobilePayment() {
        const amount = document.getElementById('mobile-amount').value;
        const network = document.getElementById('mobile-network').value;
        const number = document.getElementById('mobile-number').value;
        
        if (amount && number) {
            alert(`Mobile money payment of ₵${amount} via ${network} to ${number} processed successfully!`);
        } else {
            alert('Please fill in all mobile money details.');
        }
    }
    
    // User Management Functions
    function showAddUserForm() {
        document.getElementById('add-user-form').style.display = 'block';
    }
    
    function hideAddUserForm() {
        document.getElementById('add-user-form').style.display = 'none';
    }
    
    function saveNewUser() {
        const firstname = document.getElementById('user-firstname').value;
        const lastname = document.getElementById('user-lastname').value;
        const email = document.getElementById('user-email').value;
        const role = document.getElementById('user-role').value;
        
        if (firstname && lastname && email) {
            alert(`New ${role} user "${firstname} ${lastname}" created successfully!`);
            hideAddUserForm();
            // Clear form
            document.getElementById('user-firstname').value = '';
            document.getElementById('user-lastname').value = '';
            document.getElementById('user-email').value = '';
            document.getElementById('user-phone').value = '';
            document.getElementById('user-password').value = '';
        } else {
            alert('Please fill in all required user details.');
        }
    }
    
    function searchUsers() {
        const searchTerm = document.getElementById('user-search').value;
        if (searchTerm) {
            alert(`Searching for users: ${searchTerm}`);
        } else {
            alert('Please enter a search term.');
        }
    }
    
    function adminLogout() {
        if (confirm('Are you sure you want to logout?')) {
            window.location.href = '../../index.html';
        }
    }

    // Initialize dashboard
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Admin Dashboard Loaded - All sections are functional');
    });
    </script>
</body>
</html>