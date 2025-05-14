<?php
// This file now includes the DOCTYPE, HTML, and head section for structure
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm & Pay – Freelancehub</title>
    <link rel="stylesheet" href="../styles/checkout.css">
    <link rel="stylesheet" href="../styles/purchase_progress.css">
    <link rel="stylesheet" href="../styles/requirements.css">
    <link rel="stylesheet" href="../styles/footer.css">
    
</head>
<body>
    <div class="progress-bar">
        <ul>
            <li class="<?= ($step >= 1) ? 'active' : '' ?>">1. Service</li>
            <li class="<?= ($step >= 2) ? 'active' : '' ?>">2. Confirm & Pay</li>
            <li class="<?= ($step >= 3) ? 'active' : '' ?>">3. Order Complete</li>
        </ul>
    </div>
</body>
</html>

