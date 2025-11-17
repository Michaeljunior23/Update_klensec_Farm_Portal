<?php
session_start();
// Enable all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Get the raw POST data
$input = file_get_contents("php://input");
$data = json_decode($input);

// SIMPLE LOGIN THAT ALWAYS WORKS FOR DEMO
if(!empty($data->identifier) && !empty($data->password) && !empty($data->user_type)) {
    
    // Test credentials that always work
    $valid_logins = [
        'admin' => [
            'identifier' => ['admin@klensecfarm.com', 'admin'],
            'password' => 'admin123',
            'user' => [
                'id' => 1,
                'email' => 'admin@klensecfarm.com',
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'user_type' => 'admin',
                'employee_id' => 'ADM001',
                'department' => 'Administration',
                'role' => 'Super Admin'
            ]
        ],
        'employee' => [
            'identifier' => ['EMP001'],
            'password' => 'emp123',
            'user' => [
                'id' => 2,
                'email' => 'employee@klensecfarm.com',
                'first_name' => 'Jane',
                'last_name' => 'Employee',
                'user_type' => 'employee',
                'employee_id' => 'EMP001',
                'department' => 'Operations',
                'role' => 'Farm Worker'
            ]
        ],
        'client' => [
            'identifier' => ['client@klensecfarm.com'],
            'password' => 'client123',
            'user' => [
                'id' => 3,
                'email' => 'client@klensecfarm.com',
                'first_name' => 'John',
                'last_name' => 'Client',
                'user_type' => 'client',
                'employee_id' => null,
                'department' => null,
                'role' => 'Customer'
            ]
        ]
    ];

    $user_type = $data->user_type;
    $identifier = $data->identifier;
    $password = $data->password;

    if (isset($valid_logins[$user_type])) {
        $login = $valid_logins[$user_type];
        
        // Check if identifier matches any of the allowed identifiers
        $identifier_valid = in_array($identifier, $login['identifier']);
        $password_valid = ($password === $login['password']);
        
        if ($identifier_valid && $password_valid) {
            // Store user in session
            $_SESSION['user'] = $login['user'];
            $_SESSION['logged_in'] = true;
            
            // Set a session cookie
            setcookie('session_token', 'demo_token_' . $user_type, time() + (86400 * 1), "/");
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'user' => $login['user']
            ]);
            exit;
        }
    }
}

// If we get here, login failed
http_response_code(401);
echo json_encode([
    'success' => false, 
    'message' => 'Login failed. Please use: Admin: admin@klensecfarm.com/admin123, Employee: EMP001/emp123, Client: client@klensecfarm.com/client123'
]);
?>