<?php

$db = new PDO('sqlite:../database/data.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_service'])) {
    if (isset($_POST['service_id']) && $_POST['service_id'] !== null) {
        $deleteStmt = $db->prepare("DELETE FROM Services WHERE id = :service_id");
        $deleteStmt->bindParam(':service_id', $_POST['service_id'], PDO::PARAM_INT);
        $deleteStmt->execute();

        header('Location: ../pages/my_services.php');
        exit();
    } else {
        echo "Error: service_id is missing or invalid.";
    }
}
?>