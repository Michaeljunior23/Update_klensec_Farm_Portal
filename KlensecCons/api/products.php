<?php
require_once __DIR__ . '/../auth/Auth.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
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

class ProductAPI {
    private $conn;
    private $table_name = "products";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // GET all products
    public function getAllProducts() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE is_active = 1 ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $row;
        }
        
        return $products;
    }
    
    // GET single product
    public function getProduct($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id AND is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // CREATE new product (admin only)
    public function createProduct($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET name=:name, description=:description, price=:price, 
                  category=:category, stock_quantity=:stock_quantity";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':stock_quantity', $data['stock_quantity']);
        
        return $stmt->execute();
    }
}

// Handle request
$method = $_SERVER['REQUEST_METHOD'];
$productAPI = new ProductAPI();

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            $product = $productAPI->getProduct($_GET['id']);
            echo json_encode(['success' => true, 'data' => $product]);
        } else {
            $products = $productAPI->getAllProducts();
            echo json_encode(['success' => true, 'data' => $products]);
        }
        break;
        
    case 'POST':
        // Only admin can create products
        if ($user['user_type'] != 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Admin access required']);
            break;
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        if($productAPI->createProduct($data)) {
            echo json_encode(['success' => true, 'message' => 'Product created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create product']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>