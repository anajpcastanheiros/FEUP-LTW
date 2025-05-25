<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/authentication/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
}

include('../pages/db_connection.php');

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $delivery_time = intval($_POST['delivery_time_days']);
    $skills = trim($_POST['skills']);
    $user_id = $_SESSION['user_id'];

    $media_url = null;
    if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        $filename = basename($_FILES['media']['name']);
        $target_dir = "../images/";
        $target_path = $target_dir . uniqid() . "_" . $filename;
        if (move_uploaded_file($_FILES['media']['tmp_name'], $target_path)) {
            $media_url = basename($target_path);
        } else {
            $error_message = "Error uploading file.";
        }
    }

    if (!$error_message) {
        try {
            $stmt = $conn->prepare(
                "INSERT INTO Services (user_id, title, description, media_url, category_id, price, delivery_time_days, skills)
                 VALUES (:user_id, :title, :description, :media_url, :category_id, :price, :delivery_time_days, :skills)"
            );
            $stmt->execute([
                ':user_id' => $user_id,
                ':title' => $title,
                ':description' => $description,
                ':media_url' => $media_url,
                ':category_id' => $category_id,
                ':price' => $price,
                ':delivery_time_days' => $delivery_time,
                ':skills' => $skills
            ]);
            header('Location: ../pages/my_services.php');
            exit();
        } catch (PDOException $e) {
            $error_message = "Error adding service: " . $e->getMessage();
        }
    }
}

$stmt = $conn->query("SELECT id, name FROM Categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>