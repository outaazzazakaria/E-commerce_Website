
<?php
session_start();

require_once "../config/database.php";

$wishlist = $_SESSION['wishlist'] ?? [];
$products = [];

if (!empty($wishlist)) {

    $ids = array_map('intval', array_keys($wishlist));
    $ids = array_filter($ids, fn($id) => $id > 0);

    if (!empty($ids)) {

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $pdo->prepare(
            "SELECT * FROM products
             WHERE id IN ($placeholders) AND actif = 1"
        );

        $stmt->execute(array_values($ids));

        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Wishlist | ZACK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/Navbar.css">

    <style>
        .wishlist-page {
            min-height: 70vh;
            padding: 60px 0;
        }

        .wishlist-title {
            font-weight: 700;
            margin-bottom: 35px;
        }

        .wishlist-card {
            border: 1px solid #eee;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
            height: 100%;
            background: #fff;
        }

        .wishlist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .wishlist-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }

        .wishlist-card-body {
            padding: 20px;
        }

        .wishlist-price {
            font-size: 19px;
            font-weight: 700;
            color: #dc3545;
        }

        .empty-wishlist {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-wishlist i {
            font-size: 65px;
            color: #dc3545;
        }
    </style>
</head>

<body>

<?php require_once "components/navbar.php"; ?>

    <main class="container wishlist-page">

        <h2 class="wishlist-title">
            <i class="bi bi-heart text-danger"></i>
            My Wishlist
        </h2>

        <?php if (empty($products)): ?>

            <div class="empty-wishlist">

                <i class="bi bi-heart"></i>

                <h3 class="mt-3">Your Wishlist is Empty</h3>

                <p class="text-muted">
                    You haven't added any products to your wishlist yet.
                </p>

                <a href="products.php" class="btn btn-dark mt-3">
                    Explore Products
                </a>

            </div>

        <?php else: ?>

            <div class="row g-4">

                <?php foreach ($products as $product): ?>

                    <div class="col-md-6 col-lg-4 col-xl-3">

                        <div class="wishlist-card">

                            <img
                                src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['nom']) ?>"
                            >

                            <div class="wishlist-card-body">

                                <h5>
                                    <?= htmlspecialchars($product['nom']) ?>
                                </h5>

                                <p class="wishlist-price">
                                    <?= number_format((float)$product['prix'], 2) ?> DH
                                </p>

                                <div class="d-flex gap-2">

                                    <a
                                        href="product-details.php?id=<?= (int)$product['id'] ?>"
                                        class="btn btn-dark flex-grow-1"
                                    >
                                        View Product
                                    </a>

                                    <form method="POST" action="wishlist-action.php">

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?= (int)$product['id'] ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="remove_from_wishlist"
                                            class="btn btn-outline-danger"
                                            title="Remove from Wishlist"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

    <?php require_once "components/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
