<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Database.php';

class Subscription {
    private $sessionManager;
    private $db;
    private $conn;

    public function __construct() {
        $this->sessionManager = new SessionManager();
        if (!isset($_SESSION['user_id'])) {
            exit;
        }
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function saveSubscription() {
        $data = json_decode(file_get_contents("php://input"));
        $subscription_id = $data->subscriptionID;
        $user_id = $_SESSION['user_id'];

        $stmt = $this->conn->prepare("INSERT INTO subscriptions (user_id, subscription_id, status, created_at) VALUES (?, ?, 'active', NOW())");
        $stmt->bind_param("is", $user_id, $subscription_id);
        $stmt->execute();
    }
}

$subscription = new Subscription();
$subscription->saveSubscription();
?>
