<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Database.php';

$session = new SessionManager();

class FilterCriteria {
    private $conn;

    public function __construct($dbConn) {
        $this->conn = $dbConn;
        $this->handleRequest();
    }

    private function handleRequest() {
        header('Content-Type: application/json');

        if (!$this->checkAuthorization()) {
            echo json_encode(['error' => 'Unauthorized']);
            exit();
        }

        $city = isset($_POST['city']) ? trim($_POST['city']) : '';
        $location_types = isset($_POST['location_types']) && is_array($_POST['location_types'])
            ? $_POST['location_types'] : [];

        if ($city === '' && empty($location_types)) {
            echo json_encode(['error' => 'No filters provided']);
            exit();
        }

        // Fully parameterised query (no raw user input in the SQL string).
        $sql    = "SELECT DISTINCT location_name FROM travel_blogs WHERE 1=1";
        $params = [];
        $types  = '';

        if ($city !== '') {
            $sql      .= " AND city_name LIKE ?";
            $params[]  = '%' . $city . '%';
            $types    .= 's';
        }

        if (!empty($location_types)) {
            $placeholders = implode(',', array_fill(0, count($location_types), '?'));
            $sql         .= " AND location_type IN ($placeholders)";
            foreach ($location_types as $type) {
                $params[] = $type;
                $types   .= 's';
            }
        }

        $sql .= " LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            echo json_encode(['error' => 'Query failed']);
            exit();
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo json_encode(['location_name' => $row['location_name']]);
        } else {
            echo json_encode(['error' => 'No matching location found']);
        }

        $stmt->close();
        $this->conn->close();
        exit();
    }

    private function checkAuthorization() {
        return isset($_SESSION['admin_id']) || isset($_SESSION['user_id']);
    }
}

$db = new Database();
$filterCriteria = new FilterCriteria($db->getConnection());
?>
