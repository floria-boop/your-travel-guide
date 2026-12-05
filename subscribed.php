<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Database.php';

class Subscribed {
    private $sessionManager;
    private $db;
    private $conn;
    private $data;
    private $subscriptionID;
    private $userID;

    public function __construct() {
        $this->sessionManager = new SessionManager();
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo "User not logged in";
            exit();
        }
        $this->db = new Database();
        $this->conn = $this->db->getConnection();

        $this->data = json_decode(file_get_contents("php://input"), true);
        if (!isset($this->data['subscriptionID']) || empty($this->data['subscriptionID'])) {
            http_response_code(400);
            echo "Missing subscription ID";
            exit();
        }
        $this->subscriptionID = $this->data['subscriptionID'];
        $this->userID = $_SESSION['user_id'];
    }

    public function processSubscription() {
        $check = $this->conn->prepare("SELECT id FROM subscriptions WHERE user_id = ?");
        $check->bind_param("i", $this->userID);
        $check->execute();
        $check->store_result();

        if ($check->num_rows === 0) {
            $stmt = $this->conn->prepare("INSERT INTO subscriptions (user_id, subscription_id, status, created_at) VALUES (?, ?, 'active', NOW())");
            $stmt->bind_param("is", $this->userID, $this->subscriptionID);

            if ($stmt->execute()) {
                echo "Subscription recorded successfully";
            } else {
                http_response_code(500);
                echo "Insert failed";
            }
            $stmt->close();
        } else {
            echo "User already subscribed.";
        }
        $check->close();
        $this->conn->close();
    }
}

$subscribed = new Subscribed();
$subscribed->processSubscription();
?>
