<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| Wishlist AJAX handler (same page)
|--------------------------------------------------------------------------
*/
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['toggle_wishlist'])
) {
    header('Content-Type: application/json; charset=utf-8');

    if (!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = [];
    }

    $productId = (int) ($_POST['product_id'] ?? 0);

    if ($productId <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Produit invalide.',
            'count' => count($_SESSION['wishlist'])
        ]);
        exit;
    }

    $wishlistCheck = $pdo->prepare(
        "SELECT id FROM products WHERE id = ? AND actif = 1 LIMIT 1"
    );
    $wishlistCheck->execute([$productId]);

    if (!$wishlistCheck->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Produit introuvable.',
            'count' => count($_SESSION['wishlist'])
        ]);
        exit;
    }

    if (isset($_SESSION['wishlist'][$productId])) {
        unset($_SESSION['wishlist'][$productId]);
        $added = false;
    } else {
        $_SESSION['wishlist'][$productId] = true;
        $added = true;
    }

    echo json_encode([
        'success' => true,
        'added' => $added,
        'count' => count($_SESSION['wishlist'])
    ]);
    exit;
}


/* Categories */
$categories = $pdo->query("
    SELECT *
    FROM categories
    ORDER BY id ASC
    LIMIT 6
")->fetchAll();

/* New Arrivals */
$newProducts = $pdo->query("
    SELECT products.*, categories.nom AS category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE products.actif = 1
    ORDER BY products.id DESC
    LIMIT 8
")->fetchAll();

/* Best Sellers */
$bestProducts = $pdo->query("
    SELECT products.*, categories.nom AS category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    WHERE products.actif = 1
    ORDER BY products.id ASC
    LIMIT 8
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZACK - Home</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= @filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <link rel="stylesheet" href="assets/css/Navbar.css?v=<?= @filemtime(__DIR__ . '/assets/css/Navbar.css') ?>">
    <link rel="stylesheet" href="assets/css/home.css?v=<?= @filemtime(__DIR__ . '/assets/css/home.css') ?>">
</head>

<body>

<?php require_once "components/navbar.php"; ?>


<!-- ================= HERO ================= -->
<section class="hero-section">
  <div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-indicators">
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">

      <!-- Slide 1 : Laptop -->
      <div class="carousel-item active">
        <div class="hero-slide hero-slide-1">
          <div class="hero-label">
            <i class="bi bi-patch-check-fill hero-badge"></i>
            <small>A remarkable<br>variety of</small>
            <strong>LAPTOP</strong>
          </div>
          <div class="hero-media">
            <img src="assets/images/banners/banner1.png" alt="Laptops">
          </div>
          <div class="hero-text">
            <h2>Everyday to Professional</h2>
            <p>An unmatched variety of laptops</p>
            <a href="products.php" class="hero-btn hero-btn-dark">Buy</a>
          </div>
        </div>
      </div>

      <!-- Slide 2 : Smartphones -->
      <div class="carousel-item">
        <div class="hero-slide hero-slide-2">
          <div class="hero-label">
            <small>Flagship</small>
            <strong>SMART<br>PHONES</strong>
          </div>
          <div class="hero-media">
            <img src="assets/images/banners/banner2.png" alt="Smartphones">
          </div>
          <div class="hero-text">
            <h2>Flagship<br>Smartphones</h2>
            <a href="products.php" class="hero-btn hero-btn-light">Buy</a>
          </div>
        </div>
      </div>

      <!-- Slide 3 : Gadgets -->
      <div class="carousel-item">
        <div class="hero-slide hero-slide-3">
          <div class="hero-label">
            <small>Various</small>
            <strong>SMART<br>GADGETS</strong>
          </div>
          <div class="hero-media">
            <img src="assets/images/banners/banner3.png" alt="Smart gadgets">
          </div>
          <div class="hero-text">
            <h2>All Kinds of<br>Smart Gadgets</h2>
            <a href="products.php" class="hero-btn hero-btn-white">Buy</a>
          </div>
        </div>
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>

  </div>
</section>


<!-- ================= QUICK SERVICES ================= -->
<section class="py-4">
    <div class="container">
        <div class="row g-3">

            <div class="col-md-3">
                <div class="service-box">
                    <i class="bi bi-truck"></i>
                    <div>
                        <h6>Free Delivery</h6>
                        <p>On orders over 500 DH</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="service-box">
                    <i class="bi bi-shield-check"></i>
                    <div>
                        <h6>Secure Payment</h6>
                        <p>100% secure payment</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="service-box">
                    <i class="bi bi-headset"></i>
                    <div>
                        <h6>Support 24/7</h6>
                        <p>We're here to help</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="service-box">
                    <i class="bi bi-arrow-repeat"></i>
                    <div>
                        <h6>Easy Returns</h6>
                        <p>Simple return process</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ================= CATEGORIES ================= -->
<section class="categories-section py-5">
    <div class="container">

        <div class="section-header">
            <h2>Shop by Category</h2>
            <a href="products.php">
                View All
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">

            <?php foreach ($categories as $category): ?>

                <div class="col-6 col-md-4 col-lg-2">

                    <a
                        href="products.php?category=<?= $category['id'] ?>"
                        class="category-card"
                    >
                        <div class="category-image">
                            <img
                                src="assets/images/categories/<?= htmlspecialchars($category['image']) ?>"
                                alt="<?= htmlspecialchars($category['nom']) ?>"
                            >
                        </div>

                        <h5>
                            <?= htmlspecialchars($category['nom']) ?>
                        </h5>
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- ================= NEW ARRIVALS ================= -->
<section class="products-section py-5">
    <div class="container">

        <div class="section-header">
            <div>
                <span class="section-subtitle">JUST ARRIVED</span>
                <h2>New Arrivals</h2>
            </div>
            <a href="products.php">
                View All
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">

            <?php foreach ($newProducts as $product): ?>

                <?php $inWishlist = isset($_SESSION['wishlist'][$product['id']]); ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="product-card">

                        <div class="product-image">

                            <!-- Badge + Heart (same row, top left) -->
                            <div class="product-top-left">

                                <span class="product-badge">New</span>

                                <form method="POST" action="" class="wishlist-heart-form">
                                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                    <button
                                        type="submit"
                                        name="toggle_wishlist"
                                        class="wishlist-btn <?= $inWishlist ? 'is-added' : '' ?>"
                                        aria-label="<?= $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' ?>"
                                        title="<?= $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' ?>"
                                    >
                                        <i class="bi <?= $inWishlist ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                                    </button>
                                </form>

                            </div>

                            <img
                                src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['nom']) ?>"
                            >

                            <span class="product-category">
                                <?= htmlspecialchars($product['category_name']) ?>
                            </span>

                        </div>


                        <div class="product-info">

                            <h5><?= htmlspecialchars($product['nom']) ?></h5>

                            <div class="product-meta">

                                <div class="rating">
                                    <i class="bi bi-star-fill"></i>
                                    5.0
                                </div>

                                <strong class="product-price">
                                    <?= number_format($product['prix'], 2) ?> DH
                                </strong>

                            </div>

                            <div class="product-actions">
                                <a href="product-details.php?id=<?= $product['id'] ?>" class="product-btn-cart">Add to Cart</a>
                                <a href="product-details.php?id=<?= $product['id'] ?>" class="product-btn-buy">Buy Now</a>
                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- ================= PROMO ================= -->
<section class="promo-section">
    <div class="">
        <div class="promo-box">

            <div>
                <span>Limited offer</span>
                <h2>Upgrade Your Setup</h2>
                <p>Discover our best products and exclusive offers.</p>
                <a href="products.php" class="btn btn-light">Shop Now</a>
            </div>

            <i class="bi bi-laptop promo-icon"></i>

        </div>
    </div>
</section>


<!-- ================= BEST SELLERS ================= -->
<section class="products-section py-5">
    <div class="container">

        <div class="section-header">
            <div>
                <span class="section-subtitle">MOST POPULAR</span>
                <h2>Best Sellers</h2>
            </div>
            <a href="products.php">
                View All
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">

            <?php foreach ($bestProducts as $product): ?>

                <?php $inWishlist = isset($_SESSION['wishlist'][$product['id']]); ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="product-card">

                        <div class="product-image">

                            <!-- Badge + Heart (same row, top left) -->
                            <div class="product-top-left">

                                <span class="product-badge bestseller">Best Seller</span>

                                <form method="POST" action="" class="wishlist-heart-form">
                                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                    <button
                                        type="submit"
                                        name="toggle_wishlist"
                                        class="wishlist-btn <?= $inWishlist ? 'is-added' : '' ?>"
                                        aria-label="<?= $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' ?>"
                                        title="<?= $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' ?>"
                                    >
                                        <i class="bi <?= $inWishlist ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                                    </button>
                                </form>

                            </div>

                            <img
                                src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['nom']) ?>"
                            >

                            <span class="product-category">
                                <?= htmlspecialchars($product['category_name']) ?>
                            </span>

                        </div>


                        <div class="product-info">

                            <h5><?= htmlspecialchars($product['nom']) ?></h5>

                            <div class="product-meta">

                                <div class="rating">
                                    <i class="bi bi-star-fill"></i>
                                    5.0
                                </div>

                                <strong class="product-price">
                                    <?= number_format($product['prix'], 2) ?> DH
                                </strong>

                            </div>

                            <div class="product-actions">
                                <a href="product-details.php?id=<?= $product['id'] ?>" class="product-btn-cart">Add to Cart</a>
                                <a href="product-details.php?id=<?= $product['id'] ?>" class="product-btn-buy">Buy Now</a>
                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- ================= DELIVERY ================= -->
<section class="delivery-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-7">
                <span>Zack delivers to you</span>
                <h2>Fast & Reliable Delivery</h2>
                <p>
                    Order online and receive your products
                    directly at your doorstep.
                </p>
                <a href="products.php" class="btn btn-primary">Shop Now</a>
            </div>

            <div class="col-md-5 text-center">
                <i class="bi bi-truck delivery-icon"></i>
            </div>

        </div>
    </div>
</section>


<!-- ================= NEWSLETTER ================= -->
<section class="newsletter-section">
    <div class="">
        <div class="newsletter-box text-center">

            <span>Stay updated</span>

            <h2>Subscribe to our newsletter</h2>

            <p>Get the latest products and exclusive offers.</p>

            <form class="newsletter-form" method="post" action="#">
                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    aria-label="Email address"
                    required
                >
                <button type="submit">Subscribe</button>
            </form>

        </div>
    </div>
</section>


<?php require_once "components/footer.php"; ?>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

<script src="assets/js/main.js"></script>
<script src="assets/js/home.js"></script>


<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".wishlist-heart-form").forEach((form) => {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const button = form.querySelector(".wishlist-btn");
            const icon = button ? button.querySelector("i") : null;

            if (!button || !icon || button.disabled) return;

            button.disabled = true;

            try {
                const formData = new FormData(form);
                // FormData(form) does not include the submit button, so add it manually
                formData.append("toggle_wishlist", "1");

                const response = await fetch(window.location.href, {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    }
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || "Impossible de modifier la Wishlist.");
                }

                // Update the clicked heart without reloading the page.
                icon.classList.toggle("bi-heart-fill", result.added);
                icon.classList.toggle("bi-heart", !result.added);
                button.classList.toggle("is-added", result.added);
                button.title = result.added ? "Remove from Wishlist" : "Add to Wishlist";
                button.setAttribute(
                    "aria-label",
                    result.added ? "Remove from Wishlist" : "Add to Wishlist"
                );

                // Update the Wishlist badge in the navbar.
                const wishlistLink = document.querySelector(
                    'a[href="wishlist.php"], a[href$="/wishlist.php"]'
                );

                if (wishlistLink) {
                    let badge = wishlistLink.querySelector(".wishlist-count-badge");

                    if (result.count > 0) {
                        if (!badge) {
                            badge = document.createElement("span");
                            badge.className = "wishlist-count-badge";
                            wishlistLink.appendChild(badge);
                        }

                        badge.textContent = result.count > 99 ? "99+" : result.count;
                        badge.setAttribute("aria-hidden", "true");
                    } else if (badge) {
                        badge.remove();
                    }

                    wishlistLink.setAttribute(
                        "aria-label",
                        `Wishlist (${result.count} items)`
                    );
                }
            } catch (error) {
                console.error(error);
                alert(error.message || "Une erreur est survenue.");
            } finally {
                button.disabled = false;
            }
        });
    });
});
</script>

</body>
</html>