<?php
require_once 'classes/SessionManager.php';

class Success {
    private $sessionManager;

    public function __construct() {
        $this->sessionManager = new SessionManager();
        $this->setPremium();
        $this->redirect();
    }

    private function setPremium() {
        $_SESSION['is_premium'] = true;
    }

    private function redirect() {
        header("Location: tour-planner.php");
        exit();
    }
}

new Success();
?>
