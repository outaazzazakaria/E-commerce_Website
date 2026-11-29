<?php

session_start();

$order_id = $_GET['id'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Order Confirmed</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body>

<div class="container text-center py-5">

    <h1 class="text-success">
        ✓ Order Confirmed
    </h1>

    <p class="mt-3">
        Thank you for your order.
    </p>

    <p>
        Order number:
        <strong>#<?= htmlspecialchars($order_id) ?></strong>
    </p>

    <a
        href="products.php"
        class="btn btn-primary mt-3"
    >
        Continue Shopping
    </a>

</div>

</body>

</html>