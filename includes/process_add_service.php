<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/authentication/login.php");
    exit();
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
        $tmp_path = $_FILES['media']['tmp_name'];
        $filename = $_FILES['media']['name'];

        // Validate MIME type
        $mime = mime_content_type($tmp_path);
        if (strpos($mime, 'image/') !== 0) {
            $error_message = "Invalid file type.";
        } else {
            // Restrict extensions
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_exts)) {
                $error_message = "Unsupported image format.";
            } else {
                // Safe unique name
                $new_name = uniqid('img_', true) . "." . $ext;
                $target_dir = "../images/";
                $target_path = $target_dir . $new_name;

                if (move_uploaded_file($tmp_path, $target_path)) {
                    $media_url = $new_name;
                } else {
                    $error_message = "Error uploading file.";
                }
            }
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

    // optionally store $error_message in session to show later
    $_SESSION['error_message'] = $error_message;
    header('Location: ../pages/add_service_form.php'); // or wherever your form is
    exit();
}
?>
