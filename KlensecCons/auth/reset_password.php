<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once __DIR__ . '/Auth.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->token) && !empty($data->new_password)) {
    $auth = new Auth();
    
    if($auth->resetPassword($data->token, $data->new_password)) {
        http_response_code(200);
        echo json_encode(array("success" => true, "message" => "Password reset successfully."));
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Invalid or expired token."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Token and new password are required."));
}
?>