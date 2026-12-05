<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Database.php';

$session = new SessionManager();

class DeletePlace {
    private $conn;
    private $session;

    public function __construct($dbConn, $sessionManager) {
        $this->conn = $dbConn;
        $this->session = $sessionManager;
        $this->handleDeletion();
    }

    private function handleDeletion() {
        if (!isset($_GET['id'])) {
            $this->session->setMessage("Invalid request: missing id.", "error");
            header("Location: view-places.php");
            exit;
        }

        $id = intval($_GET['id']);
        $stmt = $this->conn->prepare("DELETE FROM travel_blogs WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $this->session->setMessage("<span style='color: green;'>Place deleted successfully!</span>");
        } else {
            $this->session->setMessage("<span style='color: red;'>Error deleting place.</span>");
        }

        $stmt->close();
        $this->conn->close();

        header("Location: view-places.php");
        exit;
    }
}

$db = new Database();
$deletePlace = new DeletePlace($db->getConnection(), $session);
?>
