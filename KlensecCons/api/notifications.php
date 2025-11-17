<?php
require_once __DIR__ . '/../auth/Auth.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Verify user session
$auth = new Auth();
$user = null;

if(isset($_COOKIE['session_token'])) {
    $user = $auth->verifySession($_COOKIE['session_token']);
}

if (!$user) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

class NotificationAPI {
    private $conn;
    private $table_name = "notifications";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // GET notifications for current user
    public function getUserNotifications($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE user_id = :user_id 
                  ORDER BY created_at DESC 
                  LIMIT 10";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $notifications = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $notifications[] = $row;
        }
        
        return $notifications;
    }
    
    // CREATE notification
    public function createNotification($user_id, $title, $message, $type = 'info') {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, title=:title, message=:message, type=:type";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':type', $type);
        
        return $stmt->execute();
    }
    
    // MARK notification as read
    public function markAsRead($notification_id) {
        $query = "UPDATE " . $this->table_name . " SET is_read = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $notification_id);
        
        return $stmt->execute();
    }
}

// Handle request
$method = $_SERVER['REQUEST_METHOD'];
$notificationAPI = new NotificationAPI();

switch($method) {
    case 'GET':
        $notifications = $notificationAPI->getUserNotifications($user['id']);
        echo json_encode(['success' => true, 'data' => $notifications]);
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if($notificationAPI->createNotification($user['id'], $data['title'], $data['message'], $data['type'] ?? 'info')) {
            echo json_encode(['success' => true, 'message' => 'Notification created']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create notification']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>