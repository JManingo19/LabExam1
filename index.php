<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electric Bill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-center mb-4">Eco-Friendly Electric Bill</h4>
                    <form action="calculate.php" method="POST">
                        <div class="mb-3">
                            <label for="consumer_name" class="form-label">Consumer Name</label>
                            <input type="text" class="form-control" id="consumer_name" name="consumer_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="previous_reading" class="form-label">Previous Reading (kWh)</label>
                            <input type="number" class="form-control" id="previous_reading" name="previous_reading" min="0" step="any" required>
                        </div>
                        <div class="mb-3">
                            <label for="current_reading" class="form-label">Current Reading (kWh)</label>
                            <input type="number" class="form-control" id="current_reading" name="current_reading" min="0" step="any" required>
                        </div>
                        <div class="mb-3">
                            <label for="customer_type" class="form-label">Customer Type</label>
                            <select class="form-select" id="customer_type" name="customer_type" required>
                                <option value="" disabled selected>Select Type</option>
                                <option value="Residential">Residential</option>
                                <option value="Commercial">Commercial</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Calculate</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>