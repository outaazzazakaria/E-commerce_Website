<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

$ids = array_keys($cart);

$placeholders = implode(',', array_fill(0, count($ids), '?'));

$stmt = $pdo->prepare("
    SELECT *
    FROM products
    WHERE id IN ($placeholders)
");

$stmt->execute($ids);

$products = $stmt->fetchAll();

$total = 0;

foreach ($products as $product) {
    $total += $product['prix'] * $cart[$product['id']];
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);
    $ville = trim($_POST['ville']);

    if ($nom && $prenom && $telephone && $adresse && $ville) {

        $pdo->beginTransaction();

        try {

            /*
             * CREATE ORDER
             */

            $stmt = $pdo->prepare("
                INSERT INTO orders
                (user_id, total, statut, adresse_livraison, ville_livraison,
                 telephone_livraison, methode_paiement)
                VALUES (?, ?, 'Pending', ?, ?, ?, 'Cash on Delivery')
            ");

            $stmt->execute([
                $_SESSION['user_id'],
                $total,
                $adresse,
                $ville,
                $telephone
            ]);

            $order_id = $pdo->lastInsertId();


            /*
             * ORDER ITEMS
             */

            $stmtItem = $pdo->prepare("
                INSERT INTO order_items
                (order_id, product_id, product_name, quantity, unit_price, subtotal)
                VALUES (?, ?, ?, ?, ?, ?)
            ");


            /*
             * UPDATE STOCK
             */

            $stmtStock = $pdo->prepare("
                UPDATE products
                SET stock = stock - ?
                WHERE id = ?
                AND stock >= ?
            ");


            foreach ($products as $product) {

                $quantity = $cart[$product['id']];

                $subtotal = $product['prix'] * $quantity;

                $stmtItem->execute([
                    $order_id,
                    $product['id'],
                    $product['nom'],
                    $quantity,
                    $product['prix'],
                    $subtotal
                ]);

                $stmtStock->execute([
                    $quantity,
                    $product['id'],
                    $quantity
                ]);

                if ($stmtStock->rowCount() !== 1) {
                    throw new RuntimeException('Insufficient stock');
                }
            }


            $pdo->commit();

            unset($_SESSION['cart']);

            header(
                "Location: order-success.php?id=" . $order_id
            );

            exit;

        } catch (Exception $e) {

            $pdo->rollBack();

            $message = "An error occurred. Please try again.";
        }

    } else {

        $message = "Please fill in all fields.";
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>ZACK - Checkout</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

    <link
        rel="stylesheet"
        href="assets/css/Navbar.css"
    >

    <link
        rel="stylesheet"
        href="assets/css/checkout.css?v=<?= filemtime(__DIR__ . '/assets/css/checkout.css') ?>"
    >

</head>

<body>

<?php require_once "components/navbar.php"; ?>


<main class="checkout-page">
<section class="container py-5">

    <div class="checkout-heading">
        <span class="checkout-step">Final step</span>
        <h1>Checkout</h1>
    </div>


    <?php if ($message): ?>

        <div class="checkout-alert" role="alert">
            <i class="bi bi-exclamation-circle"></i>
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>


    <div class="row g-4 align-items-start">


        <!-- CUSTOMER INFORMATION -->

        <div class="col-lg-7">

            <div class="checkout-card checkout-form-card">

                <div class="checkout-card-heading">
                    <span class="checkout-card-icon"><i class="bi bi-truck"></i></span>
                    <div>
                        <span class="checkout-card-kicker">Shipping details</span>
                        <h2>Delivery Information</h2>
                    </div>
                </div>


                <form method="POST">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>
                                First Name
                            </label>

                            <input
                                type="text"
                                name="prenom"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>
                                Last Name
                            </label>

                            <input
                                type="text"
                                name="nom"
                                class="form-control"
                                required
                            >

                        </div>

                    </div>


                    <div class="mb-3">

                        <label>
                            Phone
                        </label>

                        <input
                            type="tel"
                            name="telephone"
                            class="form-control"
                            placeholder="06XXXXXXXX"
                            required
                        >

                    </div>


                    <div class="mb-3">

                        <label>
                            Address
                        </label>

                        <textarea
                            name="adresse"
                            class="form-control"
                            rows="3"
                            required
                        ></textarea>

                    </div>


                    <div class="mb-4">

                        <label>
                            City
                        </label>

                        <input
                            type="text"
                            name="ville"
                            class="form-control"
                            required
                        >

                    </div>


                    <button
                        type="submit"
                        class="checkout-submit"
                    >
                        <span>Place Order</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

            </div>

        </div>


        <!-- ORDER SUMMARY -->

        <div class="col-lg-5">

            <div class="checkout-card checkout-summary-card">

                <div class="checkout-card-heading">
                    <span class="checkout-card-icon"><i class="bi bi-bag-check"></i></span>
                    <div>
                        <span class="checkout-card-kicker">Review</span>
                        <h2>Your Order</h2>
                    </div>
                </div>


                <?php foreach ($products as $product): ?>

                    <?php
                    $quantity = $cart[$product['id']];
                    $subtotal = $product['prix'] * $quantity;
                    ?>

                    <div class="checkout-product">
                        <img
                            src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                            alt="<?= htmlspecialchars($product['nom']) ?>"
                        >
                        <div class="checkout-product-info">
                            <strong><?= htmlspecialchars($product['nom']) ?></strong>
                            <span>Quantity: <?= $quantity ?></span>
                        </div>
                        <strong class="checkout-product-price">
                            <?= number_format($subtotal, 2) ?> DH
                        </strong>
                    </div>

                <?php endforeach; ?>


                <hr>


                <div class="checkout-total">
                    <div>
                        <span>Shipping</span>
                        <strong>Free</strong>
                    </div>
                    <div class="checkout-total-line">
                        <strong>Total</strong>
                        <strong><?= number_format($total, 2) ?> DH</strong>
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>
</main>


<?php require_once "components/footer.php"; ?>

</body>
</html>