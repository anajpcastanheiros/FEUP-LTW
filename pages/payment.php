<?php
session_start();

$step = 3;

include(__DIR__ . '/db_connection.php'); 

if (!isset($_SESSION['user_id'])) {
    header("Location: ../authentication/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
    header("Location: ../services.php");
    exit();
}

include("../includes/header2.php");
include '../includes/purchase_progress.php'; 

include('db_connection.php');

$cardNumber = htmlspecialchars($_POST['card_number']);
$expDate = htmlspecialchars($_POST['exp_date']);
$cvc = htmlspecialchars($_POST['cvc']);
$cardholderName = htmlspecialchars($_POST['card_name']);
$billingName = htmlspecialchars($_POST['billing_name']);
$billingCountry = htmlspecialchars($_POST['billing_country']);

if (!$cardNumber || !$expDate || !$cvc || !$cardholderName || !$billingName || !$billingCountry) {
    die("All fields are required.");
}

$serviceId = $_SESSION['service_id'];
$clientId = $_SESSION['client_id'];
$freelancerId = $_SESSION['freelancer_id'];

$stmt = $conn->prepare("SELECT name FROM Users WHERE id = ?");
$stmt->execute([$clientId]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);
$clientName = $client ? $client['name'] : 'Unknown';

$paymentStatus = 'successful';
$orderStatus = 'Pending';
$totalAmount = $_SESSION['total_price'];
$paymentDate = date('Y-m-d H:i:s');
$deliveryTimeDays = $_SESSION['delivery_time_days'];
$endDate = date('Y-m-d H:i:s', strtotime("+$deliveryTimeDays days", strtotime($paymentDate)));
$serviceTitle = $_SESSION['service_title'];
$servicePrice = $_SESSION['price'];

$serviceLink = "<a href='/pages/service_exp.php?id=$serviceId'>" . htmlspecialchars($serviceTitle) . "</a>";
$clientLink = "<a href='/pages/profile.php?id=$clientId'>" . htmlspecialchars($clientName) . "</a>";

$message = "You have an order for '$serviceLink' from $clientLink (user: $clientId).";
$type = "Order";
$isRead = 0;

try {
    $stmt = $conn->prepare("INSERT INTO Notifications (user_id, type, message, is_read, created_at) 
        VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$freelancerId, $type, $message, $isRead, $paymentDate]);

    $stmt = $conn->prepare("INSERT INTO Orders(service_id, client_id, freelancer_id, order_status, start_date, end_date, total_price) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$serviceId, $clientId, $freelancerId, $orderStatus, $paymentDate, $endDate, $totalAmount]);

    $orderId = $conn->lastInsertId();

    $stmt = $conn->prepare("INSERT INTO Payments(order_id, payment_status, amount, done_at) 
        VALUES (?, ?, ?, ?)");
    $stmt->execute([$orderId, $paymentStatus, $totalAmount, $paymentDate]);

    $stmt = $conn->prepare("
        UPDATE Messages
        SET offer_status = 'archived'
        WHERE ((sender_id = :client AND receiver_id = :freelancer)
            OR (sender_id = :freelancer AND receiver_id = :client))
        AND content LIKE '%\"type\":\"offer\"%'
    ");
    $stmt->execute([
        ':client' => $client_id,
        ':freelancer' => $freelancer_id
    ]);
    ?>
    <div class="payment-confirmation-container">
        <div class="payment-confirmation">
            <h2>Payment Successful!</h2>
            <p>Your order has been successfully placed. Thank you for your purchase.</p>

            <div class="order-summary">
                <h3>Order Summary</h3>
                <p><strong>Service:</strong> <?= htmlspecialchars($serviceTitle) ?></p>
                <p>
                  <strong>Service Price:</strong>
                  <span style="text-decoration: line-through; color: #999;">€<?= number_format($_SESSION['original_price'] ?? $servicePrice, 2) ?></span>
                  <span>€<?= number_format($servicePrice, 2) ?></span>
                </p>
                <p><strong>Service Fee:</strong> €5.00</p>
                <p><strong>Total Price:</strong> €<?= number_format($totalAmount, 2) ?></p>
                <p><strong>Delivery Time:</strong> <?= $deliveryTimeDays ?> days</p>
            </div>
        </div>
    </div>
    <?php
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

include("../includes/footer.php");
exit();
?>