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
            header("Location: ../pages/homepage.php");
            exit();
        } catch (PDOException $e) {
            $error_message = "Error adding service: " . $e->getMessage();
        }
    }
}

$stmt = $conn->query("SELECT id, name FROM Categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Service</title>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f2f2f2;
        }
        .add-service-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #007bff;
            color: white;
            font-size: 32px;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            z-index: 999;
        }
        .add-service-form {
            display: none;
            position: fixed;
            bottom: 100px;
            right: 30px;
            background-color: white;
            padding: 20px;
            width: 340px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            z-index: 998;
            transition: all 0.3s ease-in-out;
        }
        .add-service-form h3 {
            font-size: 1.4rem;
            margin-bottom: 1rem;
            color: #333;
        }
        .add-service-form input,
        .add-service-form textarea,
        .add-service-form select {
            width: 92%;
            margin-bottom: 12px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }
        .add-service-form input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        .add-service-form input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .close-btn {
            float: right;
            cursor: pointer;
            font-size: 20px;
            color: #888;
            margin-bottom: 10px;
        }
        .message {
            margin: 20px;
            font-weight: bold;
            text-align: center;
        }
        .message.success {
            color: green;
        }
        .message.error {
            color: red;
        }
    </style>
</head>
<body>

<!-- Floating Add Button -->
<button class="add-service-btn" onclick="toggleForm()">+</button>

<!-- Form Widget -->
<div class="add-service-form" id="serviceForm">
    <div class="close-btn" onclick="toggleForm()">✕</div>
    <h3>Add New Service</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="number" name="price" placeholder="Price (€)" step="0.01" required>
        <input type="number" name="delivery_time_days" placeholder="Delivery Time (Days)" min="1" required>
        <input type="text" name="skills" placeholder="Skills (comma separated)" required>
        <select name="category_id" required>
            <option value="" disabled selected>Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>">
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="file" name="media" accept="image/*" required>
        <input type="submit" value="Add Service">
    </form>
</div>

<script>
    function toggleForm() {
        const form = document.getElementById("serviceForm");
        form.style.display = form.style.display === "block" ? "none" : "block";
    }
</script>

</body>
</html>
