<?php
session_start();
include('../db_connection.php');

// Access control: only allow admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<h2>Access Denied</h2>";
    echo "<p>Sorry, you don't have the privileges to add categories.</p>";
    exit();
}

$success_message = '';
$error_message = '';

// Handle delete request
if (isset($_GET['delete'])) {
    $category_id = intval($_GET['delete']);
    try {
        $stmt = $conn->prepare("DELETE FROM Categories WHERE id = :id");
        $stmt->bindParam(':id', $category_id);
        $stmt->execute();
        $success_message = "Category deleted successfully!";
    } catch (PDOException $e) {
        $error_message = "Error deleting category: " . $e->getMessage();
    }
}

// Handle category submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name']);

    if (!empty($category_name)) {
        try {
            $stmt = $conn->prepare("INSERT INTO Categories (name) VALUES (:name)");
            $stmt->bindParam(':name', $category_name);
            $stmt->execute();
            $success_message = "Category added successfully!";
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error_message = "This category already exists.";
            } else {
                $error_message = "Error adding category: " . $e->getMessage();
            }
        }
    } else {
        $error_message = "Category name cannot be empty.";
    }
}

// Fetch all categories
$categories_stmt = $conn->query("SELECT id, name FROM Categories");
$categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
    <link rel="stylesheet" href="../../styles/forms.css">
</head>
<body>
    <div class="form-container">
        <h2>Add New Category</h2>

        <?php if ($success_message): ?>
            <p style="color: green;"><?php echo $success_message; ?></p>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form method="POST" action="add_category.php">
            <label for="category_name">Category Name:</label>
            <input type="text" name="category_name" id="category_name" required>
            <input type="submit" value="Add Category">
        </form>

        <?php if (!empty($categories)): ?>
            <div class="category-list">
                <h3>Existing Categories</h3>
                <ul>
                    <?php foreach ($categories as $cat): ?>
                        <li>
                            <span><?= htmlspecialchars($cat['name']) ?></span>
                            <a href="?delete=<?= $cat['id'] ?>" class="delete-button" onclick="return confirm('Are you sure you want to delete this category?');">
                                Delete
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <br>
        <a href="javascript:history.back()" class="btn-cancel">← Go Back</a>
    </div>
</body>
</html>