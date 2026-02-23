<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Friendly Bill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="eco.css">
</head>
<body>

<div class="form-container">
    <h2 class="text-center text-success mb-4">Eco-Friendly Bill</h2>
    
    <form id="billForm" action="process_bill.php" method="POST" onsubmit="return validateReadings()">
        <div class="mb-3">
            <label for="consumer_name">Consumer Name</label>
            <input type="text" name="consumer_name" class="form-control" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="previous_reading">Previous (kWh)</label>
                <input type="number" name="previous_reading" id="prev" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="current_reading">Current (kWh)</label>
                <input type="number" name="current_reading" id="curr" class="form-control" required>
            </div>
        </div>

        <div class="mb-4">
            <label for="customer_type">Customer Type</label>
            <select class="form-select" name="customer_type">
                <option value="Residential">Residential</option>
                <option value="Commercial">Commercial</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success w-100">Calculate Bill</button>
        
        <div id="js-error" class="alert alert-danger mt-3" style="display: none; font-size: 0.9rem;">
            <strong>Invalid Reading:</strong> Current reading cannot be lower than previous.
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'reading'): ?>
            <div class="alert alert-danger mt-3 text-center" style="font-size: 0.9rem;">
                <strong>Server Error:</strong> Please check your readings.
            </div>
        <?php endif; ?>
    </form>
</div>

<script>
function validateReadings() {
    const prevValue = parseFloat(document.getElementById('prev').value);
    const currValue = parseFloat(document.getElementById('curr').value);
    const errorDiv = document.getElementById('js-error');

    if (prevValue > currValue) {
        // Show the error message at the bottom
        errorDiv.style.display = "block";
        return false; // Stop form submission
    }
    
    errorDiv.style.display = "none";
    return true; 
}
</script>

</body>
</html>