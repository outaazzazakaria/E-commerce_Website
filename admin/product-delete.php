<?php

require_once "../config/database.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    UPDATE products
    SET actif = 0
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: products.php");

exit;