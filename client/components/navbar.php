
<?php

/* Current page */
$currentPage = basename($_SERVER['PHP_SELF']);

/* Start session */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/* Cart count */
$cartCount = 0;

foreach ($_SESSION['cart'] ?? [] as $cartQuantity) {
    $cartCount += max(0, (int) $cartQuantity);
}

/* Wishlist count */
$wishlistCount = count($_SESSION['wishlist'] ?? []);

/* Get logged-in user */
$navbarUser = null;

if (!empty($_SESSION['user_id'])) {

    require_once __DIR__ . '/../../config/database.php';

    $userStmt = $pdo->prepare("
        SELECT nom, prenom, photo
        FROM users
        WHERE id = ?
        LIMIT 1
    ");

    $userStmt->execute([$_SESSION['user_id']]);

    $navbarUser = $userStmt->fetch();
}

/* User initials */
$navbarInitials = 'Z';

if ($navbarUser) {

    $navbarNameParts = array_filter([
        trim((string) ($navbarUser['prenom'] ?? '')),
        trim((string) ($navbarUser['nom'] ?? ''))
    ]);

    $navbarInitials = '';

    foreach ($navbarNameParts as $navbarNamePart) {

        $navbarInitials .= function_exists('mb_substr')
            ? mb_strtoupper(mb_substr($navbarNamePart, 0, 1, 'UTF-8'), 'UTF-8')
            : strtoupper(substr($navbarNamePart, 0, 1));
    }

    $navbarInitials = $navbarInitials ?: 'Z';
}

?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top main-nav">

    <div class="container-fluid">

        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center fw-bold" href="index.php">

            <img
                src="assets/images/logo/logo.png"
                alt="Z"
                height="30"
                width="30"
            >

            ACK

        </a>


        <!-- Mobile toggler -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse" id="mainNavbar">


            <!-- Navigation Links -->
            <ul class="navbar-nav mb-2 mb-lg-0">

                <li class="nav-item">

                    <a
                        class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>"
                        href="index.php"
                    >
                        Home
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link <?= in_array($currentPage, ['products.php', 'product-details.php']) ? 'active' : '' ?>"
                        href="products.php"
                    >
                        Products
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link <?= $currentPage === 'about.php' ? 'active' : '' ?>"
                        href="about.php"
                    >
                        About Us
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link <?= $currentPage === 'contact.php' ? 'active' : '' ?>"
                        href="contact.php"
                    >
                        Contact
                    </a>

                </li>

            </ul>


            <!-- Search -->
            <form
                class="d-flex my-3 my-lg-0"
                method="GET"
                action="products.php"
                role="search"
            >

                <div class="search-box w-100">

                    <input
                        type="text"
                        name="search"
                        class="search-input"
                        placeholder="search..."
                        aria-label="Search products"
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                    >

                    <button
                        type="submit"
                        class="search-icon"
                        aria-label="Search"
                    >

                        <svg
                            width="19"
                            height="19"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            aria-hidden="true"
                        >

                            <path d="M14 5H20" stroke="#000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>

                            <path d="M14 8H17" stroke="#000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>

                            <path d="M21 11.5C21 16.75 16.75 21 11.5 21C6.25 21 2 16.75 2 11.5C2 6.25 6.25 2 11.5 2" stroke="#000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>

                            <path d="M22 22L20 20" stroke="#000" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"></path>

                        </svg>

                    </button>

                </div>

            </form>


            <!-- Icons -->
            <div class="d-flex gap-3 align-items-center nav-icons">


                <!-- User Profile -->
                <?php if ($navbarUser): ?>

                    <a
                        href="profile.php"
                        class="user-avatar-link"
                        aria-label="My profile"
                        title="My profile"
                    >

                        <?php if (!empty($navbarUser['photo'])):

                            $navbarPhoto = $navbarUser['photo'];

                            if (
                                !preg_match('#^(https?:)?//#', $navbarPhoto)
                                && strpos($navbarPhoto, 'assets/') !== 0
                            ) {
                                $navbarPhoto = 'assets/images/users/' . $navbarPhoto;
                            }

                        ?>

                            <img
                                src="<?= htmlspecialchars($navbarPhoto, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($navbarInitials, ENT_QUOTES, 'UTF-8') ?>"
                            >

                        <?php else: ?>

                            <span class="user-avatar-initials">
                                <?= htmlspecialchars($navbarInitials, ENT_QUOTES, 'UTF-8') ?>
                            </span>

                        <?php endif; ?>

                    </a>

                <?php else: ?>

                    <a href="profile.php" aria-label="Account" title="Account">
                        <i class="bi bi-person"></i>
                    </a>

                <?php endif; ?>


                <!-- Wishlist -->
                <a
                    href="wishlist.php"
                    class="wishlist-nav-link"
                    aria-label="Wishlist (<?= $wishlistCount ?> items)"
                    title="Wishlist"
                >

                    <i class="bi bi-heart"></i>

                    <?php if ($wishlistCount > 0): ?>

                        <span class="wishlist-count-badge" aria-hidden="true">
                            <?= $wishlistCount > 99 ? '99+' : $wishlistCount ?>
                        </span>

                    <?php endif; ?>

                </a>


                <!-- Cart -->
                <a
                    href="cart.php"
                    class="cart-nav-link"
                    aria-label="Cart (<?= $cartCount ?> items)"
                    title="Cart"
                >

                    <i class="bi bi-cart3"></i>

                    <?php if ($cartCount > 0): ?>

                        <span class="cart-count-badge" aria-hidden="true">
                            <?= $cartCount > 99 ? '99+' : $cartCount ?>
                        </span>

                    <?php endif; ?>

                </a>


                <!-- Logout -->
                <?php if ($navbarUser): ?>

                    <a
                        href="logout.php"
                        class="logout-nav-link"
                        aria-label="Log out"
                        title="Log out"
                    >

                        <i class="bi bi-box-arrow-right"></i>

                    </a>

                <?php endif; ?>


            </div>

        </div>

    </div>

</nav>
