<?php
require_once __DIR__ . '/../auth/Auth.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT");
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

class OrderAPI {
    private $conn;
    private $table_name = "orders";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // GET orders based on user type
    public function getOrders($user) {
        if ($user['user_type'] == 'admin' || $user['user_type'] == 'employee') {
            // Admin/Employee can see all orders
            $query = "SELECT o.*, u.first_name, u.last_name, u.email, p.name as product_name, p.price 
                      FROM " . $this->table_name . " o 
                      JOIN users u ON o.client_id = u.id 
                      JOIN products p ON o.product_id = p.id 
                      ORDER BY o.created_at DESC";
            $stmt = $this->conn->prepare($query);
        } else {
            // Client can only see their own orders
            $query = "SELECT o.*, p.name as product_name, p.price 
                      FROM " . $this->table_name . " o 
                      JOIN products p ON o.product_id = p.id 
                      WHERE o.client_id = :client_id 
                      ORDER BY o.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':client_id', $user['id']);
        }
        
        $stmt->execute();
        
        $orders = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $orders[] = $row;
        }
        
        return $orders;
    }
    
    // CREATE new order (clients only)
    public function createOrder($client_id, $product_id, $quantity) {
        // Get product price
        $price_query = "SELECT price FROM products WHERE id = :product_id";
        $price_stmt = $this->conn->prepare($price_query);
        $price_stmt->bindParam(':product_id', $product_id);
        $price_stmt->execute();
        $product = $price_stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            return false;
        }
        
        $total_price = $product['price'] * $quantity;
        
        $query = "INSERT INTO " . $this->table_name . " 
                  SET client_id=:client_id, product_id=:product_id, quantity=:quantity, total_price=:total_price, status='pending'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':client_id', $client_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':total_price', $total_price);
        
        return $stmt->execute();
    }
    
    // UPDATE order status (admin/employees only)
    public function updateOrderStatus($order_id, $status, $employee_id = null) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status=:status, assigned_employee=:employee_id 
                  WHERE id=:order_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':employee_id', $employee_id);
        $stmt->bindParam(':order_id', $order_id);
        
        return $stmt->execute();
    }
}

// Handle request
$method = $_SERVER['REQUEST_METHOD'];
$orderAPI = new OrderAPI();

switch($method) {
    case 'GET':
        $orders = $orderAPI->getOrders($user);
        echo json_encode(['success' => true, 'data' => $orders]);
        break;
        
    case 'POST':
        // Only clients can create orders
        if ($user['user_type'] != 'client') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Only clients can create orders']);
            break;
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        if($orderAPI->createOrder($user['id'], $data['product_id'], $data['quantity'])) {
            echo json_encode(['success' => true, 'message' => 'Order created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create order']);
        }
        break;
        
    case 'PUT':
        // Only admin/employees can update orders
        if (!in_array($user['user_type'], ['admin', 'employee'])) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Permission denied']);
            break;
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        if($orderAPI->updateOrderStatus($data['order_id'], $data['status'], $user['id'])) {
            echo json_encode(['success' => true, 'message' => 'Order status updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update order']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>