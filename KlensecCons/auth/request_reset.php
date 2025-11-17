<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once __DIR__ . '/Auth.php';
include_once __DIR__ . '/../config/email.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->email)) {
    $auth = new Auth();
    $emailConfig = new EmailConfig();
    
    // Get user info for email
    $user = $auth->getUserByEmail($data->email);
    
    if($user) {
        $token = $auth->requestPasswordReset($data->email);
        
        if($token) {
            // Send email
            $emailSent = $emailConfig->sendPasswordResetEmail(
                $user['email'], 
                $user['first_name'] . ' ' . $user['last_name'],
                $token
            );
            
            http_response_code(200);
            echo json_encode(array(
                "success" => true, 
                "message" => "Password reset link has been sent to your email.",
                "demo_token" => $token // Remove in production
            ));
        } else {
            http_response_code(500);
            echo json_encode(array("message" => "Failed to generate reset token."));
        }
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "User not found."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Email is required."));
}
?>