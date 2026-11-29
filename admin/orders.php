<?php
session_start();
require_once "auth.php";
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $order_id = (int) $_POST['order_id'];
    $statut = $_POST['statut'];

    $allowed = [
        'Pending',
        'Processing',
        'Shipped',
        'Delivered',
        'Cancelled'
    ];

    if (in_array($statut, $allowed)) {

        $stmt = $pdo->prepare("
            UPDATE orders
            SET statut = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $statut,
            $order_id
        ]);
    }

    header("Location: orders.php");
    exit;
}


$stmt = $pdo->query("
    SELECT o.*, u.nom, u.prenom
    FROM orders o
    LEFT JOIN users u ON u.id = o.user_id
    ORDER BY o.created_at DESC
");

$orders = $stmt->fetchAll();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>ZACK - Orders</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/orders.css">
    <link rel="stylesheet" href="assets/css/admin.css?v=<?= filemtime(__DIR__ . '/assets/css/admin.css') ?>">

</head>

<body>


<?php require_once "components/navbar.php"; ?>
<?php require_once "components/sidebar.php"; ?>


<main class="admin-page">

    <header class="admin-page-header">
        <div><h1>Orders</h1><p>Review purchases and update delivery status.</p></div>

        <a
            href="index.php"
            class="btn btn-outline-dark"
        >
            Dashboard
        </a>

    </header>

    <div class="admin-card admin-table-card">
    <div class="admin-table-wrap">
        <table class="admin-table table table-hover align-middle">

            <thead>

                <tr>

                    <th>#</th>
                    <th>Client</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

            </thead>


            <tbody>

            <?php foreach ($orders as $order): ?>

                <tr>

                    <td>#<?= $order['id'] ?></td>

                    <td>
                        <strong><?= htmlspecialchars(trim(($order['prenom'] ?? '') . ' ' . ($order['nom'] ?? ''))) ?: 'Client' ?></strong>
                    </td>


                    <td>
                        <?= htmlspecialchars($order['telephone_livraison'] ?? 'Not provided') ?>
                    </td>


                    <td>
                        <?= htmlspecialchars($order['ville_livraison'] ?? 'Not provided') ?>
                    </td>


                    <td>

                        <strong>
                            <?= number_format(
                                $order['total'],
                                2
                            ) ?>
                            DH
                        </strong>

                    </td>


                    <td>

                        <?= date(
                            'd/m/Y H:i',
                            strtotime($order['created_at'])
                        ) ?>

                    </td>


                    <td>

                        <?php

                        $statusClass = strtolower((string) $order['statut']);
                        $badgeClass = match ($statusClass) {
                            'pending' => 'pending',
                            'processing' => 'processing',
                            'shipped' => 'shipped',
                            'delivered' => 'delivered',
                            'cancelled' => 'cancelled',
                            default => 'pending'
                        };

                        ?>

                        <span class="admin-status <?= $badgeClass ?>">
                            <?= htmlspecialchars($order['statut']) ?>
                        </span>

                    </td>


                    <td>

                        <form
                            method="POST"
                            class="d-flex gap-2"
                        >

                            <input
                                type="hidden"
                                name="order_id"
                                value="<?= $order['id'] ?>"
                            >


                            <select
                                name="statut"
                                class="form-select form-select-sm"
                            >

                                <option value="Pending" <?= $order['statut'] === 'Pending' ? 'selected' : '' ?>>Pending</option>


                                <option value="Processing" <?= $order['statut'] === 'Processing' ? 'selected' : '' ?>>Processing</option>


                                <option value="Shipped" <?= $order['statut'] === 'Shipped' ? 'selected' : '' ?>>Shipped</option>


                                <option value="Delivered" <?= $order['statut'] === 'Delivered' ? 'selected' : '' ?>>Delivered</option>


                                <option value="Cancelled" <?= $order['statut'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>

                            </select>


                            <button
                                type="submit"
                                class="btn btn-sm btn-primary"
                            >
                                Update
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>