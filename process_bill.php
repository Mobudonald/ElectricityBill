<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Capture and Sanitize Data
    $name = htmlspecialchars($_POST['consumer_name']);
    $prev = floatval($_POST['previous_reading']);
    $curr = floatval($_POST['current_reading']);
    $type = $_POST['customer_type'];

    // 2. Error Handling for Invalid Readings
    if ($prev > $curr) {
        // Redirect back to the form with an error code
        header("Location: index.php?error=reading");
        exit();
    }

    // 3. Calculation Logic
    $usage = $curr - $prev;
    
    // Rate: 10 if usage <= 200, otherwise 15
    $rate = ($usage <= 200) ? 10 : 15;
    $base_bill = $usage * $rate;

    // Surcharge Logic
    $surcharge = ($type === "Commercial") ? 500 : 0;
    
    // Total Bill
    $total = $base_bill + $surcharge;

} else {
    // Redirect if accessed directly without posting data
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="eco.css">
</head>
<body>

<div class="form-container">
    <h2 class="text-center text-success mb-4">Billing Receipt</h2>
    
    <div class="receipt-details">
        <p><strong>Consumer Name:</strong><br> <?php echo $name; ?></p>
        
        <p><strong>Customer Type:</strong><br> <?php echo $type; ?></p>
        
        <div class="row">
            <div class="col-6">
                <p><strong>Usage:</strong><br> <?php echo number_format($usage, 2); ?> kWh</p>
            </div>
            <div class="col-6">
                <p><strong>Rate per kWh:</strong><br> ₱<?php echo number_format($rate, 2); ?></p>
            </div>
        </div>

        <?php if ($surcharge > 0): ?>
            <p class="text-danger mb-1"><strong>Commercial Surcharge:</strong></p>
            <p>+ ₱<?php echo number_format($surcharge, 2); ?></p>
        <?php endif; ?>

        <hr>

        <div class="alert alert-success text-center shadow-sm">
            <p class="mb-0 text-muted" style="font-size: 0.8rem;">TOTAL BILL</p>
            <h3 class="fw-bold mb-0">₱<?php echo number_format($total, 2); ?></h3>
        </div>
    </div>

    <a href="index.php" class="btn btn-success w-100 mt-3">Calculate Another Bill</a>
</div>

</body>
</html>