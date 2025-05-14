<?php
// Simulate payment processing

session_start();

$step = 3;

include("../includes/header2.php");
include '../includes/purchase_progress.php'; 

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

$serviceId = $_SESSION['service_id'];  
$clientId = $_SESSION['client_id']; 
$freelancerId = $_SESSION['freelancer_id']; 

$paymentStatus = 'successful';
$orderStatus = 'Pending';
//$orderId = $_SESSION['order_id']; 
$totalAmount = $_SESSION['total_price']; 
$paymentDate = date('Y-m-d H:i:s');

$deliveryTimeDays = $_SESSION['delivery_time_days']; 
$endDate = date('Y-m-d H:i:s', strtotime("+$deliveryTimeDays days", strtotime($paymentDate)));

$message = "You have an order for '$serviceName' from client ID $clientId.";
$type = "Order";
$isRead = "False";

$serviceTitle = $_SESSION['service_title']; 
$servicePrice = $_SESSION['price']; 


    // Insert the order into the orders table
try {
    $stmt = $db->prepare("INSERT INTO Notifications (user_id, type, message, is_read, created_at) 
        VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$freelancerId, $type, $message, $isRead, $paymentDate]);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
try {
    $stmt = $db->prepare("INSERT INTO Orders(service_id, client_id, freelancer_id, order_status, start_date, end_date, total_price) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$serviceId, $clientId, $freelancerId, $orderStatus, $paymentDate, $endDate, $totalAmount]);

    // Fetch the last inserted order ID for reference
    $orderId = $db->lastInsertId();

    // Insert the payment record into the payments table
    $stmt = $db->prepare("INSERT INTO Payments(order_id, payment_status, amount, done_at) 
                            VALUES (?, ?, ?, ?)");
    $stmt->execute([$orderId, $paymentStatus, $totalAmount, $paymentDate]);

    ?>
    <div class="payment-confirmation-container">
        <div class="payment-confirmation">
            <h2>Payment Successful!</h2>
            <p>Your order has been successfully placed. Thank you for your purchase.</p>

            <div class="order-summary">
                <h3>Order Summary</h3>
                <p><strong>Service:</strong> <?= htmlspecialchars($serviceTitle) ?></p>
                <p><strong>Service Price:</strong> €<?= number_format($servicePrice, 2) ?></p>
                <p><strong>Service Fee:</strong> €5.00</p>
                <p><strong>Total Price:</strong> €<?= number_format($totalAmount, 2) ?></p>
                <p><strong>Delivery Time:</strong> <?= $deliveryTimeDays ?> days</p>
            </div>
        </div>
    </div>

    <?php

} catch (PDOException $e) {
    echo "Error2: " . $e->getMessage();
}

include("../includes/footer.php"); 

exit();


?>

