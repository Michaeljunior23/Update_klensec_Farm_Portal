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
    <title>Client Dashboard - Klensec Farm</title>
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
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin: 15px 0;
        }
        
        .product-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e9ecef;
            transition: transform 0.3s ease;
        }
        
        .product-item:hover {
            transform: translateY(-3px);
        }
        
        .product-price {
            color: var(--primary-green);
            font-weight: bold;
            font-size: 1.1rem;
            margin: 10px 0;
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
        
        .order-status {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .status-processing { background: #fff3cd; color: #856404; }
        .status-shipped { background: #cce7ff; color: #004085; }
        .status-delivered { background: #d4edda; color: #155724; }
        
        .payment-methods {
            background: linear-gradient(135deg, var(--primary-green), var(--light-green));
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin: 15px 0;
        }
        
        .loyalty-points {
            background: linear-gradient(135deg, var(--primary-orange), var(--dark-orange));
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin: 10px 0;
        }
        
        .support-section {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin: 15px 0;
        }
        
        .tracking-timeline {
            margin: 20px 0;
            position: relative;
        }
        
        .tracking-step {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            position: relative;
        }
        
        .tracking-step:not(:last-child):after {
            content: '';
            position: absolute;
            left: 15px;
            top: 40px;
            height: 20px;
            width: 2px;
            background: #ddd;
        }
        
        .tracking-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--primary-green);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            z-index: 1;
        }
        
        .tracking-step.active .tracking-icon {
            background: var(--primary-orange);
        }
        
        .tracking-step.completed .tracking-icon {
            background: var(--light-green);
        }
        
        .profile-upload-large {
            text-align: center;
            margin: 20px 0;
        }
        
        .profile-image-large {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-green);
            margin-bottom: 15px;
        }
        
        /* Cart Notification */
        .cart-notification {
            position: fixed;
            top: 100px;
            right: 20px;
            background: var(--primary-green);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 1001;
            display: none;
            align-items: center;
            gap: 10px;
        }
        
        .cart-notification.show {
            display: flex;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .cart-notification i {
            font-size: 1.2rem;
        }
        
        /* Order Tracking */
        .track-order-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            margin: 20px 0;
        }
        
        .tracking-map {
            height: 200px;
            background: #e9ecef;
            border-radius: 8px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
        
        .tracking-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .tracking-detail-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border-left: 4px solid var(--primary-green);
        }
        
        /* Payment Forms */
        .payment-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 15px 0;
        }
        
        .payment-form.active {
            display: block;
        }
        
        .payment-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        
        .payment-tab {
            padding: 10px 20px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }
        
        .payment-tab.active {
            border-bottom: 3px solid var(--primary-green);
            color: var(--primary-green);
            font-weight: bold;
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
                        <p style="margin: 0; font-size: 0.9rem;">Client Dashboard</p>
                    </div>
                </div>
                <div class="user-info">
                    <div class="profile-section">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'].'+'.$user['last_name']); ?>&size=45&background=2e7d32&color=ffffff" 
                             alt="Profile Picture" class="profile-image" id="clientProfileImage">
                        <div>
                            <span style="font-weight: 600;">Welcome, <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></span>
                            <br>
                            <input type="file" id="clientProfileUpload" accept="image/*" style="display: none;" onchange="uploadClientProfileImage(this)">
                            <button class="upload-btn" onclick="document.getElementById('clientProfileUpload').click()">
                                <i class="fas fa-camera"></i> Change Photo
                            </button>
                        </div>
                    </div>
                    <button class="btn-logout" onclick="clientLogout()">Logout</button>
                </div>
            </div>
        </div>
    </header>

    <!-- Cart Notification -->
    <div class="cart-notification" id="cartNotification">
        <i class="fas fa-check-circle"></i>
        <span id="cartNotificationText">Product added to cart!</span>
    </div>

    <div class="dashboard-header">
        <div class="container">
            <div class="dashboard-welcome">
                <h1>Client Dashboard</h1>
                <p style="font-size: 1.2rem; opacity: 0.9;">Welcome to your personal shopping portal</p>
                
                <div class="stats-grid">
                    <div class="stat-card" onclick="showSection('products')">
                        <span class="stat-number">3</span>
                        <span>Active Orders</span>
                    </div>
                    <div class="stat-card" onclick="showSection('orders')">
                        <span class="stat-number">12</span>
                        <span>Total Orders</span>
                    </div>
                    <div class="stat-card" onclick="showSection('spending')">
                        <span class="stat-number">₵ 1,245</span>
                        <span>Total Spent</span>
                    </div>
                    <div class="stat-card" onclick="showSection('wishlist')">
                        <span class="stat-number">5</span>
                        <span>Wishlist Items</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container dashboard-container">
        <!-- Main Dashboard -->
        <div class="dashboard-cards" id="mainDashboard">
            <!-- Shop Products Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-shopping-cart"></i> Shop Products</h3>
                <p>Browse and purchase our fresh farm products</p>
                <div class="product-grid">
                    <div class="product-item">
                        <i class="fas fa-carrot" style="color: var(--primary-orange); font-size: 2rem;"></i>
                        <div><strong>Organic Carrots</strong></div>
                        <div class="product-price">₵ 8.75/kg</div>
                        <button class="btn-primary" style="width: 100%; margin-top: 5px; padding: 8px;" onclick="addToCart('Organic Carrots', '₵ 8.75')">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                    <div class="product-item">
                        <i class="fas fa-apple-alt" style="color: #f44336; font-size: 2rem;"></i>
                        <div><strong>Fresh Apples</strong></div>
                        <div class="product-price">₵ 12.50/kg</div>
                        <button class="btn-primary" style="width: 100%; margin-top: 5px; padding: 8px;" onclick="addToCart('Fresh Apples', '₵ 12.50')">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
                <div class="payment-methods">
                    <h4>Available Payment Methods</h4>
                    <div style="display: flex; justify-content: space-around; margin-top: 10px;">
                        <div style="text-align: center;">
                            <i class="fas fa-mobile-alt" style="font-size: 1.5rem;"></i>
                            <div>Mobile Money</div>
                        </div>
                        <div style="text-align: center;">
                            <i class="fas fa-university" style="font-size: 1.5rem;"></i>
                            <div>Bank Transfer</div>
                        </div>
                        <div style="text-align: center;">
                            <i class="fas fa-credit-card" style="font-size: 1.5rem;"></i>
                            <div>Credit Card</div>
                        </div>
                    </div>
                </div>
                <button class="btn-primary" onclick="showSection('products')">
                    View All Products
                </button>
            </div>
            
            <!-- My Orders Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-clipboard-list"></i> My Orders</h3>
                <p>Track your current and previous orders</p>
                <div style="margin: 20px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Order #001</strong>
                        <span class="order-status status-processing">Processing</span><br>
                        <small>Items: Carrots, Apples, Eggs</small><br>
                        <small>Total: ₵ 156.75</small><br>
                        <small>Order Date: March 18, 2024</small>
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <strong>Order #002</strong>
                        <span class="order-status status-shipped">Shipped</span><br>
                        <small>Items: Organic Milk, Brown Rice</small><br>
                        <small>Total: ₵ 89.50</small><br>
                        <small>Order Date: March 15, 2024</small>
                    </div>
                </div>
                <button class="btn-primary" onclick="showSection('orders')">
                    View Order History
                </button>
                <button class="btn-primary" style="background: var(--primary-green); margin-top: 10px;" onclick="showSection('track-order')">
                    <i class="fas fa-truck"></i> Track Order
                </button>
            </div>

            <!-- My Wishlist Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-heart"></i> My Wishlist</h3>
                <p>Your saved favorite products</p>
                <div style="margin: 20px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong>Organic Milk</strong><br>
                            <small>₵ 12.00/liter</small>
                        </div>
                        <button class="btn-primary" style="width: auto; padding: 5px 10px;" onclick="addToCart('Organic Milk', '₵ 12.00')">
                            Add to Cart
                        </button>
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong>Brown Rice</strong><br>
                            <small>₵ 8.00/kg</small>
                        </div>
                        <button class="btn-primary" style="width: auto; padding: 5px 10px;" onclick="addToCart('Brown Rice', '₵ 8.00')">
                            Add to Cart
                        </button>
                    </div>
                </div>
                <button class="btn-primary" onclick="showSection('wishlist')">
                    Manage Wishlist
                </button>
            </div>

            <!-- My Profile Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-user-circle"></i> My Profile</h3>
                <p>Manage your account information</p>
                <div class="profile-upload">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'].'+'.$user['last_name']); ?>&size=120&background=2e7d32&color=ffffff" 
                         alt="Profile Picture" class="profile-image" id="clientProfileImageMain">
                    <div>
                        <input type="file" id="clientProfileUploadMain" accept="image/*" style="display: none;" onchange="uploadClientProfileImage(this)">
                        <button class="upload-btn" onclick="document.getElementById('clientProfileUploadMain').click()">
                            <i class="fas fa-camera"></i> Change Photo
                        </button>
                    </div>
                </div>
                <button class="btn-primary" onclick="showSection('profile')">
                    Edit Profile
                </button>
            </div>

            <!-- Payment Methods Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-wallet"></i> Payment Methods</h3>
                <p>Manage your saved payment methods</p>
                <div style="margin: 20px 0;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <i class="fas fa-mobile-alt" style="color: var(--primary-green);"></i>
                        <strong> Mobile Money</strong><br>
                        <small>MTN - •••• 7890</small>
                        <button class="btn-primary" style="float: right; width: auto; padding: 3px 8px;">Edit</button>
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                        <i class="fas fa-credit-card" style="color: var(--primary-green);"></i>
                        <strong> Credit Card</strong><br>
                        <small>Visa - •••• 4567</small>
                        <button class="btn-primary" style="float: right; width: auto; padding: 3px 8px;">Edit</button>
                    </div>
                </div>
                <button class="btn-primary" onclick="showSection('payment-methods')">
                    <i class="fas fa-plus"></i> Add Payment Method
                </button>
            </div>

            <!-- Customer Support Card -->
            <div class="dashboard-card">
                <h3><i class="fas fa-headset"></i> Customer Support</h3>
                <p>Get help with your orders and account</p>
                <div class="support-section">
                    <h4>24/7 Support Available</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div style="text-align: center;">
                            <i class="fas fa-phone" style="font-size: 1.5rem;"></i>
                            <div>Call Us</div>
                            <small>+233 20 123 4567</small>
                        </div>
                        <div style="text-align: center;">
                            <i class="fas fa-envelope" style="font-size: 1.5rem;"></i>
                            <div>Email Us</div>
                            <small>support@klensecfarm.com</small>
                        </div>
                    </div>
                </div>
                <button class="btn-primary" onclick="showSection('support')">
                    <i class="fas fa-comment-dots"></i> Contact Support
                </button>
            </div>
        </div>

        <!-- ========== PRODUCTS SECTION ========== -->
        <div id="products" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-shopping-cart"></i> All Products</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin: 20px 0;">
                <input type="text" class="form-control" placeholder="Search products..." style="width: 300px;">
                <select class="form-control" style="width: 200px;">
                    <option>All Categories</option>
                    <option>Vegetables</option>
                    <option>Fruits</option>
                    <option>Dairy</option>
                    <option>Grains</option>
                </select>
            </div>

            <div class="product-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div class="product-item">
                    <i class="fas fa-carrot" style="color: var(--primary-orange); font-size: 2.5rem;"></i>
                    <div><strong>Organic Carrots</strong></div>
                    <div class="product-price">₵ 8.75/kg</div>
                    <button class="btn-primary" style="padding: 8px;" onclick="addToCart('Organic Carrots', '₵ 8.75')">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
                <div class="product-item">
                    <i class="fas fa-apple-alt" style="color: #f44336; font-size: 2.5rem;"></i>
                    <div><strong>Fresh Apples</strong></div>
                    <div class="product-price">₵ 12.50/kg</div>
                    <button class="btn-primary" style="padding: 8px;" onclick="addToCart('Fresh Apples', '₵ 12.50')">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
                <div class="product-item">
                    <i class="fas fa-seedling" style="color: var(--primary-green); font-size: 2.5rem;"></i>
                    <div><strong>Organic Milk</strong></div>
                    <div class="product-price">₵ 12.00/liter</div>
                    <button class="btn-primary" style="padding: 8px;" onclick="addToCart('Organic Milk', '₵ 12.00')">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
                <div class="product-item">
                    <i class="fas fa-bread-slice" style="color: #8d6e63; font-size: 2.5rem;"></i>
                    <div><strong>Brown Rice</strong></div>
                    <div class="product-price">₵ 8.00/kg</div>
                    <button class="btn-primary" style="padding: 8px;" onclick="addToCart('Brown Rice', '₵ 8.00')">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
                <div class="product-item">
                    <i class="fas fa-egg" style="color: #ffeb3b; font-size: 2.5rem;"></i>
                    <div><strong>Fresh Eggs</strong></div>
                    <div class="product-price">₵ 15.00/dozen</div>
                    <button class="btn-primary" style="padding: 8px;" onclick="addToCart('Fresh Eggs', '₵ 15.00')">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
                <div class="product-item">
                    <i class="fas fa-leaf" style="color: #4caf50; font-size: 2.5rem;"></i>
                    <div><strong>Spinach</strong></div>
                    <div class="product-price">₵ 6.50/bunch</div>
                    <button class="btn-primary" style="padding: 8px;" onclick="addToCart('Spinach', '₵ 6.50')">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>
        </div>

        <!-- ========== ORDERS SECTION ========== -->
        <div id="orders" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-clipboard-list"></i> Order History</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">3</div>
                    <div>Active Orders</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">12</div>
                    <div>Total Orders</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">₵ 1,245</div>
                    <div>Total Spent</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">9</div>
                    <div>Completed</div>
                </div>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Your Orders</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>ORD001</td>
                        <td>2024-03-18</td>
                        <td>Carrots, Apples, Eggs</td>
                        <td>₵ 156.75</td>
                        <td><span class="order-status status-processing">Processing</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit" onclick="showSection('track-order')"><i class="fas fa-truck"></i></button>
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-times"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>ORD002</td>
                        <td>2024-03-15</td>
                        <td>Organic Milk, Brown Rice</td>
                        <td>₵ 89.50</td>
                        <td><span class="order-status status-shipped">Shipped</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit" onclick="showSection('track-order')"><i class="fas fa-truck"></i></button>
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-truck"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>ORD003</td>
                        <td>2024-03-10</td>
                        <td>Spinach, Carrots</td>
                        <td>₵ 45.25</td>
                        <td><span class="order-status status-delivered">Delivered</span></td>
                        <td class="action-buttons">
                            <button class="btn-edit" onclick="showSection('track-order')"><i class="fas fa-truck"></i></button>
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit"><i class="fas fa-redo"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- ========== TRACK ORDER SECTION ========== -->
        <div id="track-order" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-truck"></i> Track Your Order</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>

            <div class="track-order-section">
                <div class="form-group">
                    <label>Enter Order Number</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" class="form-control" placeholder="e.g. ORD001" id="orderNumberInput">
                        <button class="btn-primary" style="width: auto; padding: 10px 20px;" onclick="trackOrder()">
                            <i class="fas fa-search"></i> Track Order
                        </button>
                    </div>
                </div>

                <div id="trackingResults" style="display: none;">
                    <h3 style="color: var(--primary-green); margin: 20px 0;">Tracking Information for <span id="trackingOrderId"></span></h3>
                    
                    <div class="tracking-details">
                        <div class="tracking-detail-item">
                            <div style="font-weight: bold;">Order Date</div>
                            <div id="trackingOrderDate">March 18, 2024</div>
                        </div>
                        <div class="tracking-detail-item">
                            <div style="font-weight: bold;">Estimated Delivery</div>
                            <div id="trackingDeliveryDate">March 22, 2024</div>
                        </div>
                        <div class="tracking-detail-item">
                            <div style="font-weight: bold;">Current Status</div>
                            <div id="trackingStatus"><span class="order-status status-shipped">Shipped</span></div>
                        </div>
                        <div class="tracking-detail-item">
                            <div style="font-weight: bold;">Delivery Address</div>
                            <div id="trackingAddress">123 Main Street, Accra</div>
                        </div>
                    </div>

                    <div class="tracking-map">
                        <i class="fas fa-map-marker-alt" style="font-size: 2rem; margin-right: 10px;"></i>
                        <span>Live Tracking Map</span>
                    </div>

                    <h4 style="color: var(--primary-green); margin: 20px 0;">Order Timeline</h4>
                    <div class="tracking-timeline">
                        <div class="tracking-step completed">
                            <div class="tracking-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <div style="font-weight: bold;">Order Placed</div>
                                <div style="font-size: 0.9rem; color: #6c757d;">March 18, 2024 - 10:30 AM</div>
                            </div>
                        </div>
                        <div class="tracking-step completed">
                            <div class="tracking-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <div style="font-weight: bold;">Order Confirmed</div>
                                <div style="font-size: 0.9rem; color: #6c757d;">March 18, 2024 - 11:15 AM</div>
                            </div>
                        </div>
                        <div class="tracking-step completed">
                            <div class="tracking-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <div style="font-weight: bold;">Processing</div>
                                <div style="font-size: 0.9rem; color: #6c757d;">March 19, 2024 - 9:00 AM</div>
                            </div>
                        </div>
                        <div class="tracking-step active">
                            <div class="tracking-icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div>
                                <div style="font-weight: bold;">Shipped</div>
                                <div style="font-size: 0.9rem; color: #6c757d;">March 20, 2024 - 2:30 PM</div>
                                <div style="font-size: 0.9rem;">Estimated delivery: March 22, 2024</div>
                            </div>
                        </div>
                        <div class="tracking-step">
                            <div class="tracking-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <div>
                                <div style="font-weight: bold;">Out for Delivery</div>
                                <div style="font-size: 0.9rem; color: #6c757d;">Pending</div>
                            </div>
                        </div>
                        <div class="tracking-step">
                            <div class="tracking-icon">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <div>
                                <div style="font-weight: bold;">Delivered</div>
                                <div style="font-size: 0.9rem; color: #6c757d;">Pending</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========== WISHLIST SECTION ========== -->
        <div id="wishlist" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-heart"></i> My Wishlist</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card-small">
                    <div class="stat-number-small">5</div>
                    <div>Wishlist Items</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">1,250</div>
                    <div>Loyalty Points</div>
                </div>
                <div class="stat-card-small">
                    <div class="stat-number-small">2</div>
                    <div>Ready to Buy</div>
                </div>
            </div>

            <div class="product-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); margin: 25px 0;">
                <div class="product-item">
                    <i class="fas fa-seedling" style="color: var(--primary-green); font-size: 2.5rem;"></i>
                    <div><strong>Organic Milk</strong></div>
                    <div class="product-price">₵ 12.00/liter</div>
                    <div style="display: flex; gap: 5px; margin-top: 10px;">
                        <button class="btn-primary" style="width: auto; padding: 8px;" onclick="addToCart('Organic Milk', '₵ 12.00')">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                        <button class="btn-delete" style="width: auto; padding: 8px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="product-item">
                    <i class="fas fa-bread-slice" style="color: #8d6e63; font-size: 2.5rem;"></i>
                    <div><strong>Brown Rice</strong></div>
                    <div class="product-price">₵ 8.00/kg</div>
                    <div style="display: flex; gap: 5px; margin-top: 10px;">
                        <button class="btn-primary" style="width: auto; padding: 8px;" onclick="addToCart('Brown Rice', '₵ 8.00')">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                        <button class="btn-delete" style="width: auto; padding: 8px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="product-item">
                    <i class="fas fa-cheese" style="color: #ffd700; font-size: 2.5rem;"></i>
                    <div><strong>Organic Cheese</strong></div>
                    <div class="product-price">₵ 25.00/kg</div>
                    <div style="display: flex; gap: 5px; margin-top: 10px;">
                        <button class="btn-primary" style="width: auto; padding: 8px;" onclick="addToCart('Organic Cheese', '₵ 25.00')">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                        <button class="btn-delete" style="width: auto; padding: 8px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="loyalty-points">
                <h4>Loyalty Program</h4>
                <div style="font-size: 2.5rem; font-weight: bold;">1,250</div>
                <small>Points available for rewards</small>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                    <div style="text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: bold;">500 pts</div>
                        <small>10% Discount</small>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 1.5rem; font-weight: bold;">1000 pts</div>
                        <small>Free Delivery</small>
                    </div>
                </div>
                <button class="btn-primary" style="background: white; color: var(--dark-orange); margin-top: 15px;">
                    Redeem Points
                </button>
            </div>
        </div>

        <!-- ========== PROFILE SECTION ========== -->
        <div id="profile" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-user-circle"></i> Edit Profile</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>

            <div class="profile-upload-large">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'].'+'.$user['last_name']); ?>&size=150&background=2e7d32&color=ffffff" 
                     alt="Profile Picture" class="profile-image-large" id="clientProfileImageEdit">
                <div>
                    <input type="file" id="clientProfileUploadEdit" accept="image/*" style="display: none;" onchange="uploadClientProfileImage(this)">
                    <button class="upload-btn" onclick="document.getElementById('clientProfileUploadEdit').click()">
                        <i class="fas fa-camera"></i> Change Profile Photo
                    </button>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 20px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Personal Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['first_name']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['last_name']); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" class="form-control" value="+233 20 989 1476">
                    </div>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 20px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Shipping Address</h3>
                <div class="form-group">
                    <label>Street Address</label>
                    <input type="text" class="form-control" value="123 Main Street">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" class="form-control" value="Accra">
                    </div>
                    <div class="form-group">
                        <label>Postal Code</label>
                        <input type="text" class="form-control" value="00233">
                    </div>
                </div>
                <div class="form-group">
                    <label>Country</label>
                    <select class="form-control">
                        <option>Ghana</option>
                        <option>Nigeria</option>
                        <option>Kenya</option>
                        <option>South Africa</option>
                    </select>
                </div>
            </div>

            <button class="btn-primary" style="background: var(--primary-green);">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>

        <!-- ========== PAYMENT METHODS SECTION ========== -->
        <div id="payment-methods" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-wallet"></i> Payment Methods</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>

            <div class="payment-methods-grid">
                <div class="payment-card">
                    <div class="payment-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Mobile Money</h3>
                    <p>Quick and secure mobile payments</p>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
                        <strong>MTN Mobile Money</strong><br>
                        <small>•••• 7890</small>
                    </div>
                    <button class="btn-primary" style="width: auto; padding: 8px 15px;" onclick="showPaymentForm('mobile')">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>

                <div class="payment-card">
                    <div class="payment-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h3>Credit Card</h3>
                    <p>Secure card payments</p>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
                        <strong>Visa</strong><br>
                        <small>•••• 4567</small><br>
                        <small>Expires: 12/25</small>
                    </div>
                    <button class="btn-primary" style="width: auto; padding: 8px 15px;" onclick="showPaymentForm('card')">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
                
                <div class="payment-card">
                    <div class="payment-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3>Bank Transfer</h3>
                    <p>Direct bank transfers</p>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
                        <strong>Ghana Commercial Bank</strong><br>
                        <small>•••• 3210</small>
                    </div>
                    <button class="btn-primary" style="width: auto; padding: 8px 15px;" onclick="showPaymentForm('bank')">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 25px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Add New Payment Method</h3>
                
                <div class="payment-tabs">
                    <div class="payment-tab active" onclick="showPaymentForm('mobile')">Mobile Money</div>
                    <div class="payment-tab" onclick="showPaymentForm('card')">Credit/Debit Card</div>
                    <div class="payment-tab" onclick="showPaymentForm('bank')">Bank Transfer</div>
                </div>
                
                <!-- Mobile Money Form -->
                <div id="mobile-payment-form" class="payment-form active">
                    <div class="form-group">
                        <label>Mobile Network</label>
                        <select class="form-control">
                            <option>MTN</option>
                            <option>Vodafone</option>
                            <option>AirtelTigo</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="text" class="form-control" placeholder="Enter your mobile number">
                    </div>
                    <div class="form-group">
                        <label>Account Name</label>
                        <input type="text" class="form-control" placeholder="Enter account name">
                    </div>
                    <button class="btn-primary" style="background: var(--primary-green);">
                        <i class="fas fa-plus"></i> Add Mobile Money Account
                    </button>
                </div>
                
                <!-- Credit Card Form -->
                <div id="card-payment-form" class="payment-form">
                    <div class="form-group">
                        <label>Card Type</label>
                        <select class="form-control">
                            <option>Visa</option>
                            <option>MasterCard</option>
                            <option>American Express</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" class="form-control" placeholder="Enter card number">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Expiry Date</label>
                            <input type="text" class="form-control" placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="text" class="form-control" placeholder="123">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Cardholder Name</label>
                        <input type="text" class="form-control" placeholder="Enter name as on card">
                    </div>
                    <button class="btn-primary" style="background: var(--primary-green);">
                        <i class="fas fa-plus"></i> Add Credit Card
                    </button>
                </div>
                
                <!-- Bank Transfer Form -->
                <div id="bank-payment-form" class="payment-form">
                    <div class="form-group">
                        <label>Bank Name</label>
                        <select class="form-control">
                            <option>Ghana Commercial Bank</option>
                            <option>Barclays Bank</option>
                            <option>Standard Chartered</option>
                            <option>Ecobank</option>
                            <option>Stanbic Bank</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Account Number</label>
                        <input type="text" class="form-control" placeholder="Enter account number">
                    </div>
                    <div class="form-group">
                        <label>Account Name</label>
                        <input type="text" class="form-control" placeholder="Enter account name">
                    </div>
                    <div class="form-group">
                        <label>Branch Code</label>
                        <input type="text" class="form-control" placeholder="Enter branch code">
                    </div>
                    <button class="btn-primary" style="background: var(--primary-green);">
                        <i class="fas fa-plus"></i> Add Bank Account
                    </button>
                </div>
            </div>
        </div>

        <!-- ========== SUPPORT SECTION ========== -->
        <div id="support" class="content-section">
            <div class="section-header">
                <h2><i class="fas fa-headset"></i> Customer Support</h2>
                <button class="back-button" onclick="showMainDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>

            <div class="support-section">
                <h3>24/7 Support Available</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                    <div style="text-align: center;">
                        <i class="fas fa-phone" style="font-size: 2rem;"></i>
                        <div style="font-size: 1.2rem; font-weight: bold;">Call Us</div>
                        <div>+233 20 123 4567</div>
                    </div>
                    <div style="text-align: center;">
                        <i class="fas fa-envelope" style="font-size: 2rem;"></i>
                        <div style="font-size: 1.2rem; font-weight: bold;">Email Us</div>
                        <div>support@klensecfarm.com</div>
                    </div>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin: 25px 0;">
                <h3 style="color: var(--primary-green); margin-bottom: 20px;">Submit Support Ticket</h3>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" class="form-control" placeholder="Enter subject">
                </div>
                <div class="form-group">
                    <label>Order Number (if related to order)</label>
                    <input type="text" class="form-control" placeholder="Enter order number">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea class="form-control" rows="5" placeholder="Describe your issue..."></textarea>
                </div>
                <button class="btn-primary" style="background: var(--primary-green);">
                    <i class="fas fa-paper-plane"></i> Submit Ticket
                </button>
            </div>

            <h3 style="color: var(--primary-green); margin: 25px 0 15px 0;">Recent Support Tickets</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>TKT001</td>
                        <td>Order Delivery Issue</td>
                        <td><span style="color: orange; font-weight: bold;">In Progress</span></td>
                        <td>2024-03-18</td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>TKT002</td>
                        <td>Product Quality Concern</td>
                        <td><span style="color: green; font-weight: bold;">Resolved</span></td>
                        <td>2024-03-15</td>
                        <td class="action-buttons">
                            <button class="btn-edit"><i class="fas fa-eye"></i></button>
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
    
    // Profile Picture Upload
    function uploadClientProfileImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Update all profile images
                document.getElementById('clientProfileImage').src = e.target.result;
                document.getElementById('clientProfileImageMain').src = e.target.result;
                document.getElementById('clientProfileImageEdit').src = e.target.result;
                alert('Profile picture updated successfully!');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Shopping Cart Functions
    function addToCart(productName, price) {
        // Show cart notification
        const notification = document.getElementById('cartNotification');
        const notificationText = document.getElementById('cartNotificationText');
        notificationText.textContent = productName + ' added to cart! Price: ' + price;
        notification.classList.add('show');
        
        // Hide notification after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
        
        // Here you would typically add to cart in localStorage or send to server
        console.log('Added ' + productName + ' to cart. Price: ' + price);
    }
    
    function clientLogout() {
        if (confirm('Are you sure you want to logout?')) {
            window.location.href = '../../index.html';
        }
    }
    
    // Order Tracking Function
    function trackOrder() {
        const orderNumber = document.getElementById('orderNumberInput').value;
        if (!orderNumber) {
            alert('Please enter an order number');
            return;
        }
        
        // In a real application, you would fetch tracking data from the server
        // For this demo, we'll simulate a successful tracking request
        
        // Update tracking information
        document.getElementById('trackingOrderId').textContent = orderNumber;
        
        // Show tracking results
        document.getElementById('trackingResults').style.display = 'block';
        
        // Scroll to tracking results
        document.getElementById('trackingResults').scrollIntoView({ behavior: 'smooth' });
    }
    
    // Payment Method Forms
    function showPaymentForm(type) {
        // Hide all payment forms
        const forms = document.querySelectorAll('.payment-form');
        forms.forEach(form => {
            form.classList.remove('active');
        });
        
        // Remove active class from all tabs
        const tabs = document.querySelectorAll('.payment-tab');
        tabs.forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Show selected form and activate tab
        document.getElementById(type + '-payment-form').classList.add('active');
        event.target.classList.add('active');
    }

    // Initialize client dashboard
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Client Dashboard Loaded - All sections are functional');
    });
    </script>
</body>
</html>