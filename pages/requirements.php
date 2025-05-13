<?php

$step = 3;
include '../includes/purchase_progress.php'; 

session_start();  // Start the session to check payment status

// Check if the payment was successful
if (!isset($_SESSION['payment_status']) || $_SESSION['payment_status'] !== 'successful') {
    die("Unauthorized access. Please complete the payment first.");
}

// Display success message
echo "<h2>Payment Successful! Thank you for your purchase.</h2>";
echo "<p>Your payment has been processed successfully. Now, please provide the necessary details for the service.</p>";

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the project details
    $projectDetails = $_POST['project_details'];
    
    // Handle file uploads (if any)
    if (isset($_FILES['files']) && !empty($_FILES['files']['name'][0])) {
        $uploadedFiles = $_FILES['files'];
        $uploadDir = 'uploads/'; // Define where files will be stored

        // Loop through each uploaded file
        foreach ($uploadedFiles['name'] as $index => $fileName) {
            $targetFile = $uploadDir . basename($fileName);

            // Move the file to the target directory
            if (move_uploaded_file($uploadedFiles['tmp_name'][$index], $targetFile)) {
                echo "File uploaded: " . htmlspecialchars($fileName) . "<br>";
            } else {
                echo "Failed to upload file: " . htmlspecialchars($fileName) . "<br>";
            }
        }
    } else {
        echo "No files uploaded.<br>";
    }

    // Save the project details in the database or send an email
    // (Here we will just display the details for now)
    echo "<h3>Project Details:</h3>";
    echo "<p>" . htmlspecialchars($projectDetails) . "</p>";

    // Optionally, store these details in the database
    // Example: Store project details in the database (if needed)
    include '../includes/db_connect.php';  // Ensure this includes the correct DB connection setup
    $stmt = $pdo->prepare("INSERT INTO requirements (service_id, project_details, created_at) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['service_id'], $projectDetails, date('Y-m-d H:i:s')]);  // Assuming service_id is stored in session

    // Confirmation message
    echo "<p>Your project details have been submitted successfully!</p>";

    // Clear payment status from session after processing the form
    unset($_SESSION['payment_status']);
} else {
    // Display the requirements form if the page is not submitted yet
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

<?php include("../includes/footer.php"); ?>
