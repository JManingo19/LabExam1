<?php
$error       = isset($_GET['error'])       ? htmlspecialchars($_GET['error'])       : '';
$name        = isset($_GET['name'])        ? htmlspecialchars($_GET['name'])        : 'N/A';
$type        = isset($_GET['type'])        ? htmlspecialchars($_GET['type'])        : '';
$usage       = isset($_GET['usage'])       ? floatval($_GET['usage'])               : 0;
$rate        = isset($_GET['rate'])        ? floatval($_GET['rate'])                : 0;
$base_charge = isset($_GET['base_charge']) ? floatval($_GET['base_charge'])         : 0;
$surcharge   = isset($_GET['surcharge'])   ? floatval($_GET['surcharge'])           : 0;
$total_bill  = isset($_GET['total_bill'])  ? floatval($_GET['total_bill'])          : 0;

if (!$error && !$type) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-center mb-4">Bill Summary</h4>

                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error; ?>
                        </div>
                        <ul class="list-group mb-3">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Consumer Name
                                <span><?php echo $name; ?></span>
                            </li>
                        </ul>
                    <?php else: ?>
                        <ul class="list-group mb-3">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Name
                                <span><?php echo $name; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Type
                                <span><?php echo $type; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Usage
                                <span><?php echo number_format($usage, 2); ?> kWh</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Rate
                                <span>₱<?php echo number_format($rate, 2); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Base Charge
                                <span>₱<?php echo number_format($base_charge, 2); ?></span>
                            </li>
                            <?php if ($surcharge > 0): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Service Charge
                                <span>₱<?php echo number_format($surcharge, 2); ?></span>
                            </li>
                            <?php endif; ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center fw-bold bg-light">
                                Total
                                <span>₱<?php echo number_format($total_bill, 2); ?></span>
                            </li>
                        </ul>
                    <?php endif; ?>

                    <a href="index.php" class="btn btn-secondary w-100">Return</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>