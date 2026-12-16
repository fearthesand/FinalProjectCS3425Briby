<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

        function e(?string $str): string {
            return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
        }
    function requireCustomer(): void {
        if (($_SESSION['role'] ?? '') !== 'customer' || empty($_SESSION['user_id'])) {
            header('Location: login.php?role=customer');
            exit;
        }
    }

    function requireEmployee(): void {
        if (($_SESSION['role'] ?? '') !== 'employee' || empty($_SESSION['user_id'])) {
            $_SESSION["Emp"]="Emp";
            header('Location: login.php?role=employee');
            exit;
        }
        if (!empty($_SESSION['must_reset'])) {
            header('Location: login.php?action=reset_emp');
            exit;
        }
    }
?>
