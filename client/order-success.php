<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$orderId = (int) ($_GET['id'] ?? 0);

if ($orderId < 1) {
    header("Location: orders.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM orders
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: orders.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT oi.*, p.image
    FROM order_items oi
    LEFT JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();

$orderNumber = '#' . str_pad((string) $order['id'], 6, '0', STR_PAD_LEFT);
$orderDate = date('d/m/Y - H:i', strtotime($order['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - ZACK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/Navbar.css">
    <link rel="stylesheet" href="assets/css/order-success.css?v=<?= filemtime(__DIR__ . '/assets/css/order-success.css') ?>">
</head>
<body>
<?php require_once "components/navbar.php"; ?>

<main class="success-page">
    <section class="container success-container">
        <div class="success-heading">
            <div>
                <span class="success-eyebrow">Order confirmation</span>
                <h1>Thank you.</h1>
            </div>
            <a href="orders.php" class="success-back-link">
                <i class="bi bi-arrow-left"></i>
                My orders
            </a>
        </div>

        <article class="order-ticket" id="orderTicket">
            <header class="ticket-header">
                <div class="ticket-brand">
                    <span class="ticket-brand-mark">
                        <img src="assets/images/logo/logo.png" alt="ZACK">
                    </span>
                    <div>
                        <strong>ZACK</strong>
                        <span>Order receipt</span>
                    </div>
                </div>

                <div class="ticket-confirmation">
                    <span class="ticket-check"><i class="bi bi-check-lg"></i></span>
                    <div>
                        <strong>Payment confirmed</strong>
                        <span><?= htmlspecialchars($orderNumber) ?></span>
                    </div>
                </div>
            </header>

            <div class="ticket-meta">
                <div>
                    <span>Order number</span>
                    <strong><?= htmlspecialchars($orderNumber) ?></strong>
                </div>
                <div>
                    <span>Order date</span>
                    <strong><?= htmlspecialchars($orderDate) ?></strong>
                </div>
                <div>
                    <span>Status</span>
                    <strong><?= htmlspecialchars($order['statut']) ?></strong>
                </div>
                <div>
                    <span>Payment</span>
                    <strong><?= htmlspecialchars($order['methode_paiement']) ?></strong>
                </div>
            </div>

            <section class="ticket-section">
                <h2>Purchased items</h2>
                <div class="ticket-items">
                    <?php foreach ($items as $item): ?>
                        <?php $image = $item['image'] ?: 'placeholder.svg'; ?>
                        <div class="ticket-item">
                            <img
                                src="assets/images/products/<?= htmlspecialchars($image) ?>"
                                alt="<?= htmlspecialchars($item['product_name']) ?>"
                            >
                            <div class="ticket-item-info">
                                <strong><?= htmlspecialchars($item['product_name']) ?></strong>
                                <span><?= (int) $item['quantity'] ?> x <?= number_format((float) $item['unit_price'], 2) ?> DH</span>
                            </div>
                            <strong class="ticket-item-total">
                                <?= number_format((float) $item['subtotal'], 2) ?> DH
                            </strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="ticket-details">
                <section class="ticket-section">
                    <h2>Delivery address</h2>
                    <address>
                        <?= nl2br(htmlspecialchars($order['adresse_livraison'])) ?><br>
                        <?= htmlspecialchars($order['ville_livraison']) ?><br>
                        <?= htmlspecialchars($order['telephone_livraison']) ?>
                    </address>
                </section>

                <section class="ticket-summary">
                    <div>
                        <span>Subtotal</span>
                        <strong><?= number_format((float) $order['total'], 2) ?> DH</strong>
                    </div>
                    <div>
                        <span>Shipping</span>
                        <strong>Free</strong>
                    </div>
                    <div class="ticket-total">
                        <span>Total</span>
                        <strong><?= number_format((float) $order['total'], 2) ?> DH</strong>
                    </div>
                </section>
            </div>

            <footer class="ticket-footer">
                <span>ZACK e-commerce</span>
                <span>Thank you for your purchase</span>
            </footer>
        </article>

        <div class="success-actions">
            <button type="button" class="success-action success-action-primary" id="downloadTicket">
                <i class="bi bi-download"></i>
                Download ticket
            </button>
            <button type="button" class="success-action" id="printTicket">
                <i class="bi bi-printer"></i>
                Print / Save PDF
            </button>
            <a href="products.php" class="success-action">
                Continue shopping
            </a>
        </div>
    </section>
</main>

<?php require_once "components/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const ticket = document.querySelector('#orderTicket');

    document.querySelector('#printTicket')?.addEventListener('click', () => window.print());

    document.querySelector('#downloadTicket')?.addEventListener('click', () => {
        const content = ticket.innerText
            .replace(/\n{3,}/g, '\n\n')
            .trim();

        const blob = new Blob([`ZACK - ORDER RECEIPT\n${'-'.repeat(38)}\n\n${content}`], {
            type: 'text/plain;charset=utf-8'
        });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `ZACK-<?= preg_replace('/[^A-Za-z0-9]/', '-', $orderNumber) ?>.txt`;
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
    });
})();
</script>
</body>
</html>
