<?php
require_once 'classes/SessionManager.php';

class Logout {
    private $sessionManager;

    public function __construct() {
        $this->sessionManager = new SessionManager();
        $this->logout();
    }

    private function logout() {
        $this->sessionManager->destroySession();
        header("Location: login.php");
        exit();
    }
}

new Logout();
?>
