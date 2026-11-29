
<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Ajouter un produit à Wishlist
if (isset($_POST['add_to_wishlist'])) {

    $product_id = (int) $_POST['product_id'];

    if ($product_id > 0) {

        $stmt = $pdo->prepare(
            "SELECT id FROM products WHERE id = ? AND actif = 1 LIMIT 1"
        );

        $stmt->execute([$product_id]);

        if ($stmt->fetch()) {
            $_SESSION['wishlist'][$product_id] = true;
        }
    }

    header("Location: wishlist.php");
    exit;
}

// Supprimer un produit de Wishlist
if (isset($_POST['remove_from_wishlist'])) {

    $product_id = (int) $_POST['product_id'];

    unset($_SESSION['wishlist'][$product_id]);

    header("Location: wishlist.php");
    exit;
}

header("Location: wishlist.php");
exit;
