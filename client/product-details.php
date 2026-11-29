<?php

require_once "../config/database.php";

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT products.*, categories.nom AS category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE products.id = ? AND products.actif = 1
");

$stmt->execute([$id]);

$product = $stmt->fetch();

if (!$product) {
    header("Location: products.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($product['nom']) ?> - ZACK
    </title>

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
    <link rel="stylesheet" href="assets/css/product-details.css?v=<?= filemtime(__DIR__ . '/assets/css/product-details.css') ?>">

</head>

<body>

<?php require_once "components/navbar.php"; ?>


<main class="product-details-page">
    <section class="container">
        <nav class="details-breadcrumb" aria-label="Breadcrumb">
            <a href="products.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to products</a>
        </nav>

        <div class="product-detail-grid">
            <div class="details-image">
                <img
                    src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                    alt="<?= htmlspecialchars($product['nom']) ?>"
                >
            </div>

            <div class="details-info">
                <div class="details-meta">
                    <span class="details-category">
                        <?= htmlspecialchars($product['category_name']) ?>
                    </span>
                    <?php $stock = max(0, (int) $product['stock']); ?>
                    <span class="stock-badge <?= $stock === 0 ? 'out-of-stock' : '' ?>">
                        <span class="stock-dot" aria-hidden="true"></span>
                        <?= $stock === 0 ? 'Out of stock' : 'In stock' ?>
                    </span>
                </div>

                <h1><?= htmlspecialchars($product['nom']) ?></h1>

                <p class="details-price"><?= number_format($product['prix'], 2) ?> <span>DH</span></p>

                <p class="details-description">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </p>

                <?php if ($stock > 0): ?>
                    <form class="cart-form" action="cart.php" method="POST">
                        <input
                            type="hidden"
                            name="product_id"
                            value="<?= htmlspecialchars((string) $product['id']) ?>"
                        >

                        <div class="quantity-row">
                            <label for="quantity">Quantity</label>
                            <div class="quantity-control">
                                <button type="button" class="quantity-minus" aria-label="Decrease quantity">−</button>
                                <input
                                    id="quantity"
                                    type="number"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="<?= $stock ?>"
                                    inputmode="numeric"
                                >
                                <button type="button" class="quantity-plus" aria-label="Increase quantity">+</button>
                            </div>
                            <span class="stock-count"><?= $stock ?> available</span>
                        </div>

                        <div class="details-actions">
                            <button type="submit" name="add_to_cart" class="details-add-cart">
                                <i class="bi bi-bag-plus" aria-hidden="true"></i>
                                Add to Cart
                            </button>
                            <a href="products.php" class="details-continue">Continue shopping</a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="stock-empty" role="status">
                        <i class="bi bi-x-circle" aria-hidden="true"></i>
                        <div>
                            <strong>Currently unavailable</strong>
                            <span>This product is out of stock and cannot be added to your cart.</span>
                        </div>
                    </div>
                    <div class="details-actions">
                        <button type="button" class="details-add-cart" disabled>
                            <i class="bi bi-bag-x" aria-hidden="true"></i>
                            Out of stock
                        </button>
                        <a href="products.php" class="details-continue">Continue shopping</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>


<?php require_once "components/footer.php"; ?>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<script>
    const quantityInput = document.querySelector('#quantity');

    if (quantityInput) {
        const form = quantityInput.closest('.cart-form');
        const minus = form.querySelector('.quantity-minus');
        const plus = form.querySelector('.quantity-plus');
        const max = Number(quantityInput.max);

        const setQuantity = (value) => {
            const nextValue = Math.min(max, Math.max(1, value));
            quantityInput.value = nextValue;
            minus.disabled = nextValue === 1;
            plus.disabled = nextValue === max;
        };

        minus.addEventListener('click', () => setQuantity(Number(quantityInput.value) - 1));
        plus.addEventListener('click', () => setQuantity(Number(quantityInput.value) + 1));
        quantityInput.addEventListener('change', () => setQuantity(Number(quantityInput.value)));
        quantityInput.addEventListener('blur', () => setQuantity(Number(quantityInput.value)));
        form.addEventListener('submit', () => setQuantity(Number(quantityInput.value)));
        setQuantity(1);
    }
</script>

</body>

</html>