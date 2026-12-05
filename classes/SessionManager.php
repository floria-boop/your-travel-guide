<?php
class SessionManager {
    public function __construct() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function checkLogin() {
        if (!isset($_SESSION['admin_id']) && !isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit();
        }
    }

    public function getUserId() {
        return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    }

    public function getMessage() {
        if (isset($_SESSION['message'])) {
            $message = $_SESSION['message'];
            unset($_SESSION['message']);
            return $message;
        }
        return "";
    }

    public function setMessage($msg) {
        $_SESSION['message'] = $msg;
    }

    public function destroySession() {
        session_unset();
        session_destroy();
    }
}
?>
