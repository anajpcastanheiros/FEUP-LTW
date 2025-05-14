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

if ($paymentStatus == 'successful') {
    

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

        // Optionally, update the order status or send confirmation
        echo "<h2>Payment Successful!</h2>";
        echo "<p>Your order has been successfully placed. Thank you for your purchase.</p>";
    

        // Redirect or show order confirmation page
        //header('Refresh: 3; url=order_confirmation.php'); // Redirect to order confirmation page
    } catch (PDOException $e) {
        echo "Error2: " . $e->getMessage();
    }
} else {
    echo "<h2>Payment Failed</h2>";
    echo "<p>There was an issue processing your payment. Please try again later.</p>";
}


exit();


?>