
<?php

session_start();

require_once "../config/database.php";

// Search and category filters
$category = $_GET['category'] ?? null;
$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT products.*, categories.nom AS category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE products.actif = 1
";

$params = [];

// Filter by category
if ($category) {
    $sql .= " AND products.category_id = ?";
    $params[] = $category;
}

// Search products
if ($search !== '') {
    $sql .= " AND (
        products.nom LIKE ?
        OR categories.nom LIKE ?
        OR products.description LIKE ?
    )";

    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY products.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories
$categories = $pdo->query("
    SELECT *
    FROM categories
    ORDER BY nom ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZACK - Products</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/products.css">
    <link rel="stylesheet" href="assets/css/Navbar.css">

</head>

<body>

<?php require_once "components/navbar.php"; ?>


<!-- ================= HEADER ================= -->

<section class="products-header">

    <div class="container">

        <h1>Our Products</h1>

        <p>
            Discover our latest products and best deals.
        </p>

    </div>

</section>


<!-- ================= PRODUCTS ================= -->

<section class="container py-5">

    <div class="row">

        <!-- SIDEBAR -->

        <div class="col-lg-3 mb-4">

            <div class="filter-box">

                <h5 class="fw-bold mb-4">
                    Categories
                </h5>

                <a
                    href="products.php"
                    class="category-link <?= !$category ? 'active' : '' ?>"
                >
                    All Products
                </a>

                <?php foreach ($categories as $cat): ?>

                    <a
                        href="products.php?category=<?= (int)$cat['id'] ?>"
                        class="category-link <?= ((int)$category === (int)$cat['id']) ? 'active' : '' ?>"
                    >
                        <?= htmlspecialchars($cat['nom']) ?>
                    </a>

                <?php endforeach; ?>

            </div>

        </div>


        <!-- PRODUCTS -->

        <div class="col-lg-9">

            <!-- SEARCH -->

            <form
                method="GET"
                action="products.php"
                class="mb-4 search-form"
            >

                <?php if ($category): ?>
                    <input
                        type="hidden"
                        name="category"
                        value="<?= (int)$category ?>"
                    >
                <?php endif; ?>

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search products..."
                        value="<?= htmlspecialchars($search) ?>"
                    >

                    <button class="btn btn-primary">
                        <i class="bi bi-search"></i>
                        Search
                    </button>

                </div>

            </form>


            <!-- COUNT -->

            <div class="d-flex justify-content-between mb-4">

                <h5>
                    Products
                </h5>

                <span class="text-muted">
                    <?= count($products) ?> products
                </span>

            </div>


            <!-- PRODUCT CARDS -->

            <div class="row g-4">

                <?php if (count($products) > 0): ?>

                    <?php foreach ($products as $product): ?>

                        <div class="col-6 col-md-4">

                            <div class="product-card">

                                <div class="product-image">

                                    <img
                                        src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                                        alt="<?= htmlspecialchars($product['nom']) ?>"
                                    >

                                    <span class="product-category">
                                        <?= htmlspecialchars($product['category_name']) ?>
                                    </span>

                                </div>


                                <div class="product-info">

                                    <h5>
                                        <?= htmlspecialchars($product['nom']) ?>
                                    </h5>

                                    <div class="product-meta">

                                        <div class="rating">
                                            <i class="bi bi-star-fill"></i>
                                            5.0
                                        </div>

                                        <strong class="product-price">
                                            <?= number_format((float)$product['prix'], 2) ?>
                                            DH
                                        </strong>

                                    </div>


                                    <!-- PRODUCT ACTIONS -->

                                    <div class="product-actions">

                                        <a
                                            href="product-details.php?id=<?= (int)$product['id'] ?>"
                                            class="product-btn-cart"
                                        >
                                            Add to Cart
                                        </a>

                                        <a
                                            href="product-details.php?id=<?= (int)$product['id'] ?>"
                                            class="product-btn-buy"
                                        >
                                            Buy Now
                                        </a>

                                        <!-- ADD TO WISHLIST -->

                                        <form
                                            method="POST"
                                            action="wishlist-action.php"
                                            class="wishlist-product-form"
                                        >

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="<?= (int)$product['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="add_to_wishlist"
                                                class="btn btn-outline-danger"
                                                title="Add to Wishlist"
                                            >
                                                <i class="bi bi-heart"></i>
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12 text-center py-5">

                        <i class="bi bi-box-seam fs-1 text-muted"></i>

                        <h4 class="mt-3">
                            No products found
                        </h4>

                        <p class="text-muted">
                            Try another search or category.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>


<?php require_once "components/footer.php"; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
