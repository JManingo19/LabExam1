<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$consumer_name    = htmlspecialchars(trim($_POST['consumer_name']));
$previous_reading = floatval($_POST['previous_reading']);
$current_reading  = floatval($_POST['current_reading']);
$customer_type    = htmlspecialchars(trim($_POST['customer_type']));

$error = '';
if ($current_reading < $previous_reading) {
    $error = 'Invalid Reading: Current reading cannot be lower than previous.';
}

$usage       = 0;
$rate        = 0;
$base_charge = 0;
$surcharge   = 0;
$total_bill  = 0;

if (!$error) {
    $usage = $current_reading - $previous_reading;

    if ($usage <= 200) {
        $rate = 10.00;
    } else {
        $rate = 15.00;
    }

    $base_charge = $usage * $rate;
    $surcharge = ($customer_type === 'Commercial') ? 500.00 : 0.00;
    $total_bill = $base_charge + $surcharge;
}

if (!$error) {
    $params = http_build_query([
        'name'        => $consumer_name,
        'type'        => $customer_type,
        'usage'       => $usage,
        'rate'        => $rate,
        'base_charge' => $base_charge,
        'surcharge'   => $surcharge,
        'total_bill'  => $total_bill,
    ]);
    header('Location: result.php?' . $params);
    exit;
} else {
    $params = http_build_query([
        'error' => $error,
        'name'  => $consumer_name,
    ]);
    header('Location: result.php?' . $params);
    exit;
}
?>