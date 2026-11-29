<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZACK - About Us</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/about.css">
    <link rel="stylesheet" href="assets/css/Navbar.css">

</head>

<body>

<?php require_once "components/navbar.php"; ?>


<!-- ================= HEADER ================= -->

<section class="about-header">

    <div class="container">

        <h1>About Us</h1>

        <p>
            Your one-stop shop for tech, fashion, sports and more.
        </p>

    </div>

</section>


<!-- ================= STORY ================= -->

<section class="about-story py-5">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-7">

                <span class="about-pill">Our story</span>

                <h2>
                    Everything you need, in one place
                </h2>

                <p>
                    ZACK is an online store built to make shopping simple.
                    From the latest tech to fashion and sports, you will find
                    a carefully chosen selection of products at the best prices.
                </p>

                <p>
                    We focus on what matters: fast delivery, secure payment
                    and a team that is always ready to help, before and after
                    your order.
                </p>

                <a href="products.php" class="about-btn-dark">
                    Browse Products
                </a>

            </div>

            <div class="col-lg-5 text-center">

                <i class="bi bi-bag-check about-icon"></i>

            </div>

        </div>

    </div>

</section>


<!-- ================= VALUES ================= -->

<section class="about-values py-5">

    <div class="container">

        <div class="about-values-head">

            <span class="about-pill">Why ZACK</span>

            <h2>What you can count on</h2>

        </div>


        <div class="row g-4">

            <div class="col-sm-6 col-lg-3">

                <div class="about-card">

                    <i class="bi bi-truck"></i>

                    <h5>Free Delivery</h5>

                    <p>On orders over 500 DH.</p>

                </div>

            </div>


            <div class="col-sm-6 col-lg-3">

                <div class="about-card">

                    <i class="bi bi-shield-check"></i>

                    <h5>Secure Payment</h5>

                    <p>100% secure payment on every order.</p>

                </div>

            </div>


            <div class="col-sm-6 col-lg-3">

                <div class="about-card">

                    <i class="bi bi-headset"></i>

                    <h5>Support 24/7</h5>

                    <p>We are here to help whenever you need us.</p>

                </div>

            </div>


            <div class="col-sm-6 col-lg-3">

                <div class="about-card">

                    <i class="bi bi-arrow-repeat"></i>

                    <h5>Easy Returns</h5>

                    <p>A simple return process, no stress.</p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= CTA ================= -->

<section class="about-cta py-5">

    <div class="container">

        <div class="about-cta-box">

            <span class="about-pill about-pill-dark">Let's get started</span>

            <h2>Ready to find your next favorite product?</h2>

            <p>
                Discover our best products and exclusive offers.
            </p>

            <div class="about-cta-actions">

                <a href="products.php" class="about-btn-saffron">
                    Shop Now
                </a>

                <a href="contact.php" class="about-btn-outline">
                    Contact Us
                </a>

            </div>

        </div>

    </div>

</section>


<?php require_once "components/footer.php"; ?>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>