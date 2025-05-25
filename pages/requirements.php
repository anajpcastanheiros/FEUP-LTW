<?php

include '../includes/purchase_progress.php'; 

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: authentication/login.php");
    exit();
}

if (!isset($_SESSION['payment_status']) || $_SESSION['payment_status'] !== 'successful') {
    die("Unauthorized access. Please complete the payment first.");
}

echo "<h2>Payment Successful! Thank you for your purchase.</h2>";
echo "<p>Your payment has been processed successfully. Now, please provide the necessary details for the service.</p>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectDetails = $_POST['project_details'];
    
    if (isset($_FILES['files']) && !empty($_FILES['files']['name'][0])) {
        $uploadedFiles = $_FILES['files'];
        $uploadDir = 'uploads/';

        foreach ($uploadedFiles['name'] as $index => $fileName) {
            $targetFile = $uploadDir . basename($fileName);

            if (move_uploaded_file($uploadedFiles['tmp_name'][$index], $targetFile)) {
                echo "File uploaded: " . htmlspecialchars($fileName) . "<br>";
            } else {
                echo "Failed to upload file: " . htmlspecialchars($fileName) . "<br>";
            }
        }
    } else {
        echo "No files uploaded.<br>";
    }

  
    echo "<h3>Project Details:</h3>";
    echo "<p>" . htmlspecialchars($projectDetails) . "</p>";

   
    include '../includes/db_connect.php';
    $stmt = $pdo->prepare("INSERT INTO requirements (service_id, project_details, created_at) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['service_id'], $projectDetails, date('Y-m-d H:i:s')]);

    echo "<p>Your project details have been submitted successfully!</p>";

    unset($_SESSION['payment_status']);
} else {
    ?>
    <form action="requirements.php" method="POST" enctype="multipart/form-data">
        <label for="project_details">Project Details</label>
        <textarea id="project_details" name="project_details" rows="4" required></textarea>

        <label for="files">Upload Files (if any)</label>
        <input type="file" id="files" name="files[]" multiple>

        <button type="submit">Submit Requirements</button>
    </form>
    <?php
}
?>
