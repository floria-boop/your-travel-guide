<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Database.php';

$session = new SessionManager();
$db = new Database();

class Auth {
    private $conn;
    private $session;

    public function __construct($dbConn, $sessionManager) {
        $this->conn = $dbConn;
        $this->session = $sessionManager;
    }

    private function sanitize($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }

    private function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->session->setMessage('Invalid request method', 'error');
            header("Location: login.php");
            exit;
        }

        $isLogin = isset($_POST['email']) && isset($_POST['password']) && !isset($_POST['firstname']) && !isset($_POST['lastname']);
        $isSignup = isset($_POST['email']) && isset($_POST['password']) && isset($_POST['firstname']) && isset($_POST['lastname']);

        if ($isLogin) {
            $this->handleLogin();
        } elseif ($isSignup) {
            $this->handleSignup();
        } else {
            $this->session->setMessage('Invalid request parameters', 'error');
            header("Location: login.php");
            exit;
        }
    }

    private function handleLogin() {
        $email = $this->sanitize($_POST['email']);
        $password = $_POST['password'];

        if (empty($email) || empty($password)) {
            $this->session->setMessage('Email and password are required', 'error');
            header("Location: login.php");
            exit;
        }

        if (!$this->validateEmail($email)) {
            $this->session->setMessage('Invalid email format', 'error');
            header("Location: login.php");
            exit;
        }

        // Check if admin
        $stmt = $this->conn->prepare("SELECT admin_id, password FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($admin_id, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['admin_id'] = $admin_id;
                header("Location: admin-dashboard.php");
                exit;
            } else {
                $this->session->setMessage('Invalid password', 'error');
                header("Location: login.php");
                exit;
            }
        }

        // Check if normal user
        $stmt = $this->conn->prepare("SELECT user_id, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            $this->session->setMessage('Invalid credentials', 'error');
            header("Location: login.php");
            exit;
        }

        $stmt->bind_result($user_id, $hashed_password);
        $stmt->fetch();

        if (!password_verify($password, $hashed_password)) {
            $this->session->setMessage('Invalid credentials', 'error');
            header("Location: login.php");
            exit;
        }

        $_SESSION['user_id'] = $user_id;
        header("Location: index.php");
        exit;
    }

    private function handleSignup() {
        $email = $this->sanitize($_POST['email']);
        $password = $_POST['password'];
        $firstname = $this->sanitize($_POST['firstname']);
        $lastname = $this->sanitize($_POST['lastname']);

        if (empty($email) || empty($password) || empty($firstname) || empty($lastname)) {
            $this->session->setMessage('All fields are required', 'error');
            header("Location: signup.php");
            exit;
        }

        if (!$this->validateEmail($email)) {
            $this->session->setMessage('Invalid email format', 'error');
            header("Location: signup.php");
            exit;
        }

        // Check if email exists in users table
        $stmt_user = $this->conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt_user->bind_param("s", $email);
        $stmt_user->execute();
        $stmt_user->store_result();

        // Check if email exists in admins table
        $stmt_admin = $this->conn->prepare("SELECT admin_id FROM admins WHERE email = ?");
        $stmt_admin->bind_param("s", $email);
        $stmt_admin->execute();
        $stmt_admin->store_result();

        if ($stmt_user->num_rows > 0 || $stmt_admin->num_rows > 0) {
            $this->session->setMessage('Email already exists', 'error');
            header("Location: signup.php");
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (password, email, first_name, last_name) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $hashed_password, $email, $firstname, $lastname);

        if ($stmt->execute()) {
            $this->session->setMessage('Signup successful', 'success');
            header("Location: login.php");
        } else {
            $this->session->setMessage('Failed to create user', 'error');
            header("Location: signup.php");
        }
        exit;
    }
}

$auth = new Auth($db->getConnection(), $session);
$auth->handleRequest();
?>
