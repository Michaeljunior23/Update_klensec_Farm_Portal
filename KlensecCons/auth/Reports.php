<?php
require_once __DIR__ . '/../config/database.php';

class Reports {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getSalesReport($start_date, $end_date) {
        $query = "SELECT * FROM sales_reports WHERE report_date BETWEEN :start_date AND :end_date ORDER BY report_date";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserActivityReport($start_date, $end_date) {
        $query = "SELECT * FROM user_activity_reports WHERE report_date BETWEEN :start_date AND :end_date ORDER BY report_date";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSystemStats() {
        $stats = [];
        
        // Total users
        $query = "SELECT COUNT(*) as total_users FROM users WHERE is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_users'];
        
        // Total clients
        $query = "SELECT COUNT(*) as total_clients FROM users WHERE user_type = 'client' AND is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['total_clients'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_clients'];
        
        // Total employees
        $query = "SELECT COUNT(*) as total_employees FROM users WHERE user_type = 'employee' AND is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stats['total_employees'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_employees'];
        
        return $stats;
    }
}
?>