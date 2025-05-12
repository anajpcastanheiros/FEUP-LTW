<?php
// Simulate payment processing

session_start();

include('db_connection.php');

// Get the data from the payment form (this would normally be collected from the user)
$cardNumber = htmlspecialchars($_POST['card_number']);
$expDate = htmlspecialchars($_POST['exp_date']);
$cvc = htmlspecialchars($_POST['cvc']);
$cardholderName = htmlspecialchars($_POST['card_name']);
$billingName = htmlspecialchars($_POST['billing_name']);
$billingCountry = htmlspecialchars($_POST['billing_country']);

if (empty($cardNumber) || empty($expDate) || empty($cvc) || empty($cardholderName) || empty($billingName) || empty($billingCountry)) {
    die("All fields are required.");
}

// Simulate a payment process (for example, randomly success/failure)
$paymentStatus = rand(0, 1) ? 'successful' : 'failed';  // Randomly simulate success or failure

$serviceId = $_POST['service_id'] ?? null;

// Check if service_id is set in POST
if (isset($_POST['service_id'])) {
    echo "Service ID is: " . $_POST['service_id'];  // Debugging: Check if service_id is passed correctly
} else {
    die("Service ID is missing.");
}


var_dump($_POST);  // Debug: Check the POST data


// If no service ID is provided, stop and show an error
if (!$serviceId) {
    die("Service ID is missing.");
}

$stmt = $db->prepare("SELECT * FROM Services WHERE id = :id");
$stmt->execute([':id' => $serviceId]);
$service = $stmt->fetch();

// If no service found, stop the script
if (!$service) {
    die("Service not found.");
}

// Calculate the total amount (service price + service fee)
$serviceFee = 5.00;  // This is a static fee, you can adjust it as needed
$totalAmount = $service['price'] + $serviceFee; 


// Assuming you have an "orders" table to track the order status
try {
    $stmt = $db->prepare("INSERT INTO Payments (order_id, payment_status, amount, done_at) VALUES (?, ?, ?, ?)");
    $stmt->execute([1, $paymentStatus, $totalAmount, date('Y-m-d H:i:s')]);    
} catch (PDOException $e) {
    die("Error inserting payment: " . $e->getMessage());
}

$_SESSION['payment_status'] = $paymentStatus;

// Redirect user to requirements.php if payment is successful, or back to checkout.php if failed
if ($paymentStatus === 'successful') {
    header('Location: requirements.php');  // Redirect to the requirements form page
} else {
    header('Location: checkout.php');  // Redirect back to checkout if payment failed
}

exit();


?>