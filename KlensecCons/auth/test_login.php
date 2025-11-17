<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';
require_once 'auth/Auth.php';

$auth = new Auth();

echo "<h1>🔐 Login System Test</h1>";

// Test Admin Login
echo "<h3>Testing Admin Login:</h3>";
echo "Email: admin@klensecfarm.com<br>";
echo "Password: password123<br>";
$result = $auth->login('admin@klensecfarm.com', 'password123', 'admin');
echo "Result: " . json_encode($result) . "<br><br>";

// Test Client Login
echo "<h3>Testing Client Login:</h3>";
echo "Email: client@klensecfarm.com<br>";
echo "Password: password123<br>";
$result = $auth->login('client@klensecfarm.com', 'password123', 'client');
echo "Result: " . json_encode($result) . "<br><br>";

// Test Employee Login
echo "<h3>Testing Employee Login:</h3>";
echo "Employee ID: EMP001<br>";
echo "Password: password123<br>";
$result = $auth->login('EMP001', 'password123', 'employee');
echo "Result: " . json_encode($result) . "<br><br>";

echo "<h2>🎯 Try These Logins in Your Portal:</h2>";
echo "<strong>ADMIN:</strong> admin@klensecfarm.com / password123<br>";
echo "<strong>CLIENT:</strong> client@klensecfarm.com / password123<br>";
echo "<strong>EMPLOYEE:</strong> EMP001 / password123<br>";
?>