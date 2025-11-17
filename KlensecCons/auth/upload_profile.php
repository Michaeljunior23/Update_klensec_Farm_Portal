<?php
session_start();
require_once __DIR__ . '/Auth.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_picture'])) {
    
    $auth = new Auth();
    $user = null;
    
    // Check if user is logged in
    if(isset($_COOKIE['session_token'])) {
        $user = $auth->verifySession($_COOKIE['session_token']);
    }
    
    if(!$user) {
        http_response_code(401);
        echo json_encode(array("success" => false, "message" => "Not authenticated"));
        exit;
    }
    
    $upload_dir = __DIR__ . '/../uploads/profiles/';
    
    // Create directory if it doesn't exist
    if(!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file = $_FILES['profile_picture'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    // Validate file
    if(!in_array($file['type'], $allowed_types)) {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "Only JPG, PNG, and GIF files are allowed"));
        exit;
    }
    
    if($file['size'] > $max_size) {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "File size must be less than 5MB"));
        exit;
    }
    
    // Generate unique filename
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = 'profile_' . $user['id'] . '_' . time() . '.' . $file_extension;
    $upload_path = $upload_dir . $new_filename;
    
    // Upload file
    if(move_uploaded_file($file['tmp_name'], $upload_path)) {
        // Update database
        $query = "UPDATE users SET profile_picture = :profile_picture WHERE id = :user_id";
        $stmt = $auth->conn->prepare($query);
        $stmt->bindParam(':profile_picture', $new_filename);
        $stmt->bindParam(':user_id', $user['id']);
        
        if($stmt->execute()) {
            // Delete old profile picture if exists
            if($user['profile_picture'] && file_exists($upload_dir . $user['profile_picture'])) {
                unlink($upload_dir . $user['profile_picture']);
            }
            
            http_response_code(200);
            echo json_encode(array(
                "success" => true, 
                "message" => "Profile picture updated successfully",
                "image_url" => '../uploads/profiles/' . $new_filename
            ));
        } else {
            http_response_code(500);
            echo json_encode(array("success" => false, "message" => "Failed to update database"));
        }
    } else {
        http_response_code(500);
        echo json_encode(array("success" => false, "message" => "Failed to upload file"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "No file uploaded"));
}
?>