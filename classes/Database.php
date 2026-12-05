<?php
class Database {
    private $host;
    private $username;
    private $password;
    private $dbname;
    private $conn;

    public function __construct() {
        $configFile = file_exists(__DIR__ . '/../config.php')
            ? __DIR__ . '/../config.php'
            : __DIR__ . '/../config.sample.php';
        $config = require $configFile;

        $this->host     = $config['db_host'];
        $this->username = $config['db_user'];
        $this->password = $config['db_pass'];
        $this->dbname   = $config['db_name'];

        $this->connect();
    }

    private function connect() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database connection error. Please try again later.");
        }
    }

    public function getConnection() {
        return $this->conn;
    }

    public function closeConnection() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>
