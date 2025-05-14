<?php

session_start(); // Start the session to access payment status

include('db_connection.php');

$serviceId = $_GET['id'] ?? null;
$package = $_GET['package'] ?? 'basic';

// Fetch service details
$stmt = $conn->prepare("SELECT * FROM Services WHERE id = :id");
$stmt->execute([':id' => $serviceId]);
$service = $stmt->fetch();

// Order total
$serviceFee = 5.00;
$total = $service['price'] + $serviceFee;

// Define the step (this page corresponds to step 2)
$step = 2;

error_reporting(E_ALL);
ini_set('display_errors', 1);


include '../includes/purchase_progress.php'; // This now includes the DOCTYPE

$paymentStatus = $_SESSION['payment_status'] ?? null;

?>

<h1>Confirm & Pay</h1>
<!-- Rest of the checkout page content -->

<div class="container">
        <!-- Left Section: Payment Form -->
        <div class="left">
            <h2>Payment Information</h2>
            <form action="payment.php" method="post">
                <input type="hidden" name="service_id" value="<?= htmlspecialchars($serviceId) ?>">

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

        <!-- Right Section: Order Summary -->
        <div class="right">
            <h3><?= htmlspecialchars($service['title']) ?></h3>
            <p><strong><?= ucfirst($package) ?> Package</strong></p>
            <ul>
                <li>Delivery: <?= $service['delivery_time_days'] ?> days</li>
                <li>Revisions: Unlimited</li>
                <li>Skills: <?= $service['skills'] ?></li>
            </ul>
            <div class="total-box">
                <p>Service Price: €<?= number_format($service['price'], 2) ?></p>
                <p>Service Fee: €<?= number_format($serviceFee, 2) ?></p>
                <h4>Total: €<?= number_format($total, 2) ?></h4>
            </div>
        </div>
    </div>

<?php include("../includes/footer.php"); ?>



<!--
    <div id="paymentFailureModal" class="modal">
        <div class="modal-content">
            <h2>Payment Failed!</h2>
            <p>There was an issue processing your payment. Please try again later.</p>
            <button id="closeModalBtn">Close</button>
        </div>
    </div>

    <script>
        // Function to show the modal
        function showPaymentFailureModal() {
            document.getElementById('paymentFailureModal').style.display = 'block';
        }

        // Function to close the modal
        document.getElementById('closeModalBtn').onclick = function() {
            document.getElementById('paymentFailureModal').style.display = 'none';
        }

        // Show the modal if the payment status is "failed"
        
            showPaymentFailureModal();  // Show the modal if payment failed
        
    </script>
-->

