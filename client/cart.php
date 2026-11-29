
<?php

session_start();

require_once "../config/database.php";


/* ================= ADD TO CART ================= */

if (isset($_POST['add_to_cart'])) {

    $product_id = (int) $_POST['product_id'];
    $quantity = max(1, (int) $_POST['quantity']);

    $stmt = $pdo->prepare("
        SELECT *
        FROM products
        WHERE id = ? AND actif = 1
    ");

    $stmt->execute([$product_id]);

    $product = $stmt->fetch();

    if ($product) {

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $_SESSION['cart'][$product_id] =
            ($_SESSION['cart'][$product_id] ?? 0) + $quantity;
    }

    header("Location: cart.php");
    exit;
}


/* ================= UPDATE CART ================= */

if (isset($_POST['update_cart'])) {

    foreach ($_POST['quantity'] ?? [] as $product_id => $quantity) {

        $product_id = (int) $product_id;
        $quantity = (int) $quantity;

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
            continue;
        }

        $stmt = $pdo->prepare("
            SELECT stock
            FROM products
            WHERE id = ? AND actif = 1
        ");

        $stmt->execute([$product_id]);

        $productStock = $stmt->fetchColumn();

        if ($productStock !== false) {
            $_SESSION['cart'][$product_id] = min($quantity, (int)$productStock);
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }

    header("Location: cart.php");
    exit;
}


/* ================= REMOVE PRODUCT ================= */

if (isset($_GET['remove'])) {

    $product_id = (int) $_GET['remove'];

    unset($_SESSION['cart'][$product_id]);

    header("Location: cart.php");
    exit;
}


/* ================= GET PRODUCTS ================= */

$cart = $_SESSION['cart'] ?? [];

$products = [];
$total = 0;

if (!empty($cart)) {

    $ids = array_filter(
        array_map('intval', array_keys($cart)),
        fn($id) => $id > 0
    );

    if (!empty($ids)) {

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $pdo->prepare("
            SELECT *
            FROM products
            WHERE id IN ($placeholders)
            AND actif = 1
        ");

        $stmt->execute(array_values($ids));

        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($products as $product) {

            $quantity = (int)($cart[$product['id']] ?? 1);

            $total += (float)$product['prix'] * $quantity;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZACK - Cart</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/Navbar.css">

    <link
        rel="stylesheet"
        href="assets/css/cart.css?v=<?= filemtime(__DIR__ . '/assets/css/cart.css') ?>"
    >

</head>

<body>

<?php require_once "components/navbar.php"; ?>


<main class="cart-page">

    <section class="container py-5">

        <h1 class="cart-page-title mb-4">
            Shopping Cart
        </h1>


        <?php if (empty($products)): ?>

            <div class="empty-cart text-center py-5">

                <i class="bi bi-cart-x"></i>

                <h3 class="mt-3">
                    Your cart is empty
                </h3>

                <p class="text-muted">
                    Add some products to your cart.
                </p>

                <a href="products.php" class="btn product-btn-cart">
                    Continue Shopping
                </a>

            </div>

        <?php else: ?>

            <div class="row g-4">

                <!-- CART PRODUCTS -->

                <div class="col-lg-8">

                    <form method="POST" class="cart-update-form">

                        <input type="hidden" name="update_cart" value="1">

                        <?php foreach ($products as $product): ?>

                            <?php

                            $quantity = (int)$cart[$product['id']];
                            $subtotal = (float)$product['prix'] * $quantity;

                            ?>

                            <div class="cart-item mb-3">

                                <!-- WISHLIST + NEW -->

                                <div class="cart-product-labels">

                                    <form method="POST" action="wishlist-action.php">

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?= (int)$product['id'] ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="add_to_wishlist"
                                            class="cart-wishlist-btn"
                                            title="Add to Wishlist"
                                            aria-label="Add to Wishlist"
                                        >
                                            <i class="bi bi-heart"></i>
                                        </button>

                                    </form>

                                    <span class="cart-new-badge">
                                        NEW
                                    </span>

                                </div>


                                <!-- PRODUCT IMAGE -->

                                <img
                                    src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                                    alt="<?= htmlspecialchars($product['nom']) ?>"
                                >


                                <!-- PRODUCT INFO -->

                                <div class="cart-info">

                                    <h5>
                                        <?= htmlspecialchars($product['nom']) ?>
                                    </h5>

                                    <p>
                                        <?= number_format((float)$product['prix'], 2) ?> DH
                                    </p>

                                </div>


                                <!-- QUANTITY -->

                                <div
                                    class="cart-quantity"
                                    aria-label="Quantity for <?= htmlspecialchars($product['nom']) ?>"
                                >

                                    <button
                                        type="button"
                                        class="cart-quantity-minus"
                                        aria-label="Decrease quantity"
                                    >
                                        −
                                    </button>

                                    <input
                                        type="number"
                                        name="quantity[<?= (int)$product['id'] ?>]"
                                        value="<?= $quantity ?>"
                                        min="1"
                                        max="<?= max(1, (int)$product['stock']) ?>"
                                        inputmode="numeric"
                                        aria-label="Quantity"
                                    >

                                    <button
                                        type="button"
                                        class="cart-quantity-plus"
                                        aria-label="Increase quantity"
                                    >
                                        +
                                    </button>

                                </div>


                                <!-- SUBTOTAL -->

                                <strong>
                                    <?= number_format($subtotal, 2) ?> DH
                                </strong>


                                <!-- REMOVE -->

                                <a
                                    href="cart.php?remove=<?= (int)$product['id'] ?>"
                                    class="remove"
                                    title="Remove product"
                                >
                                    <i class="bi bi-trash"></i>
                                </a>

                            </div>

                        <?php endforeach; ?>

                    </form>

                </div>


                <!-- ORDER SUMMARY -->

                <div class="col-lg-4">

                    <div class="cart-summary">

                        <h4 class="fw-bold mb-4">
                            Order Summary
                        </h4>

                        <div class="d-flex justify-content-between mb-3">

                            <span>Subtotal</span>

                            <strong>
                                <?= number_format($total, 2) ?> DH
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between mb-3">

                            <span>Shipping</span>

                            <strong>Free</strong>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-4">

                            <h5>Total</h5>

                            <h5 class="text-primary">
                                <?= number_format($total, 2) ?> DH
                            </h5>

                        </div>

                        <a
                            href="checkout.php"
                            class="btn product-btn-buy w-100"
                        >
                            Proceed to Checkout
                        </a>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </section>

</main>


<?php require_once "components/footer.php"; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

(function () {

    document.querySelectorAll('.cart-item').forEach((item) => {

        const input = item.querySelector('.cart-quantity input');
        const minus = item.querySelector('.cart-quantity-minus');
        const plus = item.querySelector('.cart-quantity-plus');

        const form = item.closest('.cart-update-form');

        if (!input || !form) return;

        const clamp = (value) => {

            const min = Number(input.min) || 1;
            const max = Number(input.max) || Number.MAX_SAFE_INTEGER;

            return Math.min(max, Math.max(min, Number(value) || min));
        };

        const submitUpdate = () => {

            input.value = clamp(input.value);
            form.requestSubmit();

        };

        minus?.addEventListener('click', () => {

            input.value = clamp(Number(input.value) - 1);
            submitUpdate();

        });

        plus?.addEventListener('click', () => {

            input.value = clamp(Number(input.value) + 1);
            submitUpdate();

        });

        input.addEventListener('change', submitUpdate);

    });

})();

</script>

</body>
</html>
