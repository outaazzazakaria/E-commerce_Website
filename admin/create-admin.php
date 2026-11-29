<?php

require_once "../config/database.php";

$password = password_hash(
    "Admin123",
    PASSWORD_DEFAULT
);

$stmt = $pdo->prepare("
    INSERT INTO users
    (
        nom,
        prenom,
        email,
        telephone,
        password,
        role
    )
    VALUES (?, ?, ?, ?, ?, 'admin')
");

$stmt->execute([
    "Admin",
    "ZACK",
    "admin@zack.ma",
    "0600000000",
    $password
]);

