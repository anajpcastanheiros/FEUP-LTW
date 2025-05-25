<?php
session_start();
include('db_connection.php');
include("../includes/header2.php");

$serviceId = $_GET['id'] ?? null;
$package = $_GET['package'] ?? 'basic';
$offer = isset($_GET['offer']) ? floatval($_GET['offer']) : null;

if (!$serviceId) {
    header("Location: services.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
}

$stmt = $conn->prepare("SELECT * FROM Services WHERE id = :id");
$stmt->execute([':id' => $serviceId]);
$service = $stmt->fetch();

if (!$service) {
    echo "Service not found.";
    exit();
}

$originalPrice = $service['price'];
$servicePrice = $offer ?? $originalPrice;
$serviceFee = 5.00;
$total = $servicePrice + $serviceFee;

// Store relevant data in session
$_SESSION['service_id'] = $serviceId;
$_SESSION['price'] = $servicePrice;
$_SESSION['original_price'] = $originalPrice;
$_SESSION['total_price'] = $total;
$_SESSION['service_title'] = $service['title'];
$_SESSION['freelancer_id'] = $service['user_id'];
$_SESSION['client_id'] = $_SESSION['user_id'];
$_SESSION['delivery_time_days'] = $service['delivery_time_days'];

$step = 2;
include('../includes/purchase_progress.php');
?>

<style>
.original-price {
    text-decoration: line-through;
    color: #999;
    margin-right: 8px;
}
.discounted-price {
    font-weight: bold;
    color: #000;
}
</style>

<div class="container">
    <div class="left">
        <h2>Payment Information</h2>
        <form action="payment.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label>Card Number</label>
            <input type="text" name="card_number" pattern="\d{16}" maxlength="16" placeholder="1234567812345678" required>
            
            <label>Expiration Date</label>
            <input type="text" name="exp_date" pattern="^(0[1-9]|1[0-2])\/\d{2}$" placeholder="MM/YY" required>
            
            <label>Security Code</label>
            <input type="text" name="cvc" pattern="^\d{3,4}$" maxlength="4" placeholder="123" required>

            <label>Cardholder Name</label>
            <input type="text" name="card_name" minlength="2" maxlength="50" placeholder="Full Name" required>

            <h3>Billing Information</h3>
            <input type="text" name="billing_name" minlength="2" placeholder="Full name" required>
            <input type="text" name="billing_country" pattern="[A-Za-z\s]{2,}" placeholder="Country" required>

            <button class="button" type="submit">Confirm & Pay €<?= number_format($total, 2) ?></button>
        </form>
    </div>

    <div class="right">
        <h3><?= htmlspecialchars($service['title']) ?></h3>
        <p><strong><?= ucfirst($package) ?> Package</strong></p>
        <ul>
            <li>Delivery: <?= htmlspecialchars($service['delivery_time_days']) ?> days</li>
            <li>Revisions: Unlimited</li>
            <li>Skills: <?= htmlspecialchars($service['skills']) ?></li>
        </ul>
        <div class="total-box">
            <p>
                <strong>Service Price:</strong>
                <?php if ($offer && $offer < $originalPrice): ?>
                    <span class="original-price">€<?= number_format($originalPrice, 2) ?></span>
                    <span class="discounted-price">€<?= number_format($servicePrice, 2) ?></span>
                <?php else: ?>
                    <span class="discounted-price">€<?= number_format($servicePrice, 2) ?></span>
                <?php endif; ?>
            </p>
            <p>Service Fee: €<?= number_format($serviceFee, 2) ?></p>
            <h4>Total: €<?= number_format($total, 2) ?></h4>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>