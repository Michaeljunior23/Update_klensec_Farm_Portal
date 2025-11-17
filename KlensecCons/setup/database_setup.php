<?php
// Database Setup Script for Klensec Farm Portal
// Run this script once to create all necessary tables

header('Content-Type: text/html; charset=utf-8');
echo "<h2>Klensec Farm Database Setup</h2>";

// Include database configuration
require_once __DIR__ . '/../config/database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    echo "<p>✅ Database connection successful</p>";
    
    // ==================== CREATE TABLES ====================
    
    // 1. Products Table
    $products_table = "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        category VARCHAR(100),
        stock_quantity INT DEFAULT 0,
        image_url VARCHAR(500),
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $conn->exec($products_table);
    echo "<p>✅ Products table created</p>";
    
    // 2. Orders Table
    $orders_table = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        client_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
        assigned_employee INT NULL,
        order_notes TEXT,
        shipping_address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        FOREIGN KEY (assigned_employee) REFERENCES users(id) ON DELETE SET NULL
    )";
    
    $conn->exec($orders_table);
    echo "<p>✅ Orders table created</p>";
    
    // 3. Notifications Table
    $notifications_table = "CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        type ENUM('info', 'success', 'warning', 'error', 'order_update') DEFAULT 'info',
        is_read BOOLEAN DEFAULT FALSE,
        related_id INT NULL,
        related_type VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    $conn->exec($notifications_table);
    echo "<p>✅ Notifications table created</p>";
    
    // 4. User Sessions Table (if not exists)
    $sessions_table = "CREATE TABLE IF NOT EXISTS user_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        session_token VARCHAR(64) NOT NULL UNIQUE,
        expires_at DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    $conn->exec($sessions_table);
    echo "<p>✅ User sessions table created</p>";
    
    // 5. Password Reset Tokens Table (if not exists)
    $reset_tokens_table = "CREATE TABLE IF NOT EXISTS password_reset_tokens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token VARCHAR(64) NOT NULL UNIQUE,
        expires_at DATETIME NOT NULL,
        used BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    $conn->exec($reset_tokens_table);
    echo "<p>✅ Password reset tokens table created</p>";
    
    // ==================== INSERT SAMPLE DATA ====================
    
    // Insert Sample Products
    $sample_products = [
        ['Organic Carrots', 'Fresh, crunchy carrots grown using sustainable methods', 8.75, 'Vegetables', 45],
        ['Fresh Apples', 'Sweet and crisp apples from our orchards', 12.50, 'Fruits', 38],
        ['Free-range Eggs', 'Farm fresh eggs from happy chickens', 18.00, 'Dairy', 25],
        ['Organic Wheat', 'Premium quality grains for your kitchen', 6.25, 'Grains', 120],
        ['Green Bell Peppers', 'Fresh bell peppers, perfect for cooking', 15.00, 'Vegetables', 32],
        ['Bananas', 'Sweet and ripe bananas', 9.50, 'Fruits', 55],
        ['Organic Milk', 'Fresh organic milk from grass-fed cows', 12.00, 'Dairy', 30],
        ['Brown Rice', 'Healthy brown rice, rich in fiber', 8.00, 'Grains', 80]
    ];
    
    $product_stmt = $conn->prepare("INSERT IGNORE INTO products (name, description, price, category, stock_quantity) VALUES (?, ?, ?, ?, ?)");
    
    $products_inserted = 0;
    foreach ($sample_products as $product) {
        try {
            $product_stmt->execute($product);
            $products_inserted++;
        } catch (PDOException $e) {
            // Skip if product already exists
        }
    }
    echo "<p>✅ {$products_inserted} sample products inserted</p>";
    
    // ==================== CREATE ADMIN USER IF NOT EXISTS ====================
    
    // Check if admin user exists
    $check_admin = $conn->prepare("SELECT id FROM users WHERE user_type = 'admin' LIMIT 1");
    $check_admin->execute();
    
    if ($check_admin->rowCount() == 0) {
        // Create default admin user
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $create_admin = $conn->prepare("INSERT INTO users (email, password_hash, first_name, last_name, user_type, employee_id, department, role, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $create_admin->execute([
            'admin@klensecfarm.com',
            $admin_password,
            'System',
            'Administrator',
            'admin',
            'ADM001',
            'Administration',
            'Super Admin',
            1
        ]);
        echo "<p>✅ Default admin user created (admin@klensecfarm.com / admin123)</p>";
    } else {
        echo "<p>✅ Admin user already exists</p>";
    }
    
    // ==================== VERIFICATION ====================
    
    echo "<h3>🎉 Database Setup Complete!</h3>";
    echo "<p><strong>Tables Created:</strong></p>";
    echo "<ul>";
    echo "<li>✅ products - Product catalog</li>";
    echo "<li>✅ orders - Order management</li>";
    echo "<li>✅ notifications - Cross-portal messaging</li>";
    echo "<li>✅ user_sessions - User authentication</li>";
    echo "<li>✅ password_reset_tokens - Password recovery</li>";
    echo "</ul>";
    
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ol>";
    echo "<li>Test your APIs by visiting: <code>/KlensecCons/api/products.php</code></li>";
    echo "<li>Login to admin dashboard with: admin@klensecfarm.com / admin123</li>";
    echo "<li>Start using the communication features between portals</li>";
    echo "</ol>";
    
    echo "<p style='color: #2e7d32; font-weight: bold;'>🚀 Your portals are now ready to communicate!</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: #f44336;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in config/database.php</p>";
}
?>