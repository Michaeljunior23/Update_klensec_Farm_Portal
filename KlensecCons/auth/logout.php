<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once __DIR__ . '/Auth.php';

$auth = new Auth();

if(isset($_COOKIE['session_token'])) {
    if($auth->logout($_COOKIE['session_token'])) {
        http_response_code(200);
        echo json_encode(array("success" => true, "message" => "Logged out successfully."));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Unable to logout."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "No active session."));
}
?>