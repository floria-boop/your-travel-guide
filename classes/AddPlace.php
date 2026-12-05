<?php
class AddPlace {
    private $conn;
    private $session;
    public $message = "";

    public function __construct($dbConn, $sessionManager) {
        $this->conn = $dbConn;
        $this->session = $sessionManager;
        $this->handleMessage();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $this->handleFormSubmission();
        }
    }

    private function handleMessage() {
        $this->message = $this->session->getMessage();
    }

    private function handleFormSubmission() {
        // Collect form data
        $country = $_POST['country_name'];
        $city = $_POST['city_name'];
        $location = $_POST['location_name'];
        $location_type = $_POST['location_type'];
        $rating = $_POST['rating'];
        $entry_ticket = $_POST['entry_ticket'];
        $explore_time = $_POST['explore_time'];
        $accessibility_rating = $_POST['accessibility_rating'];
        $activities = isset($_POST['activities']) ? implode(", ", $_POST['activities']) : '';
        $experience = $_POST['experience'];

        // Insert query
        $sql = "INSERT INTO travel_blogs 
            (country_name, city_name, location_name, location_type, rating, entry_ticket, explore_time, accessibility_rating, activities, experience) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssisssss", $country, $city, $location, $location_type, $rating, $entry_ticket, $explore_time, $accessibility_rating, $activities, $experience);

        if ($stmt->execute()) {
            $this->session->setMessage("Place added successfully!");
        } else {
            $this->session->setMessage("Error: " . $stmt->error);
        }

        $stmt->close();
        $this->conn->close();

        // Redirect to prevent form resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}
?>
