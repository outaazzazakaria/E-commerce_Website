<?php
header("Location: products.php");
exit;
/*
session_start();
require_once "auth.php";
require_once "../config/database.php";

$categories = $pdo->query("
    SELECT *
    FROM categories
    ORDER BY nom
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = (float) $_POST['prix'];
    $stock = (int) $_POST['stock'];
    $category_id = (int) $_POST['category_id'];
    $image = '';

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please select a product image.';
    } else {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['image']['tmp_name']);
        if (!isset($allowed[$mime]) || $_FILES['image']['size'] > 3 * 1024 * 1024) {
            $error = 'Use a JPG, PNG or WEBP image smaller than 3 MB.';
        } else {
            $directory = '../client/assets/images/products';
            if (!is_dir($directory)) mkdir($directory, 0777, true);
            $image = uniqid('product_') . '.' . $allowed[$mime];
            move_uploaded_file($_FILES['image']['tmp_name'], $directory . '/' . $image);
        }
    }

    if (!isset($error)) {
    $stmt = $pdo->prepare("
        INSERT INTO products
        (nom, description, prix, stock, category_id, image, actif)
        VALUES (?, ?, ?, ?, ?, ?, 1)
    ");

    $stmt->execute([
        $nom,
        $description,
        $prix,
        $stock,
        $category_id,
        $image
    ]);

    header("Location: products.php");
    exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Add Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/admin.css?v=<?= filemtime(__DIR__ . '/assets/css/admin.css') ?>">

</head>

<body>

<?php require_once "components/navbar.php"; ?>
<?php require_once "components/sidebar.php"; ?>

<main class="admin-page">
    <header class="admin-page-header"><div><h1>Add product</h1><p>Create a catalog item.</p></div></header>

    <div class="admin-card admin-form-card">
        Add Product
    </h2>

    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">

            <label>
                Product Name
            </label>

            <input
                type="text"
                name="nom"
                class="form-control"
                required
            >

        </div>


        <div class="mb-3">

            <label>
                Description
            </label>

            <textarea
                name="description"
                class="form-control"
                rows="4"
            ></textarea>

        </div>


        <div class="row">

            <div class="col-md-4 mb-3">

                <label>
                    Price
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="prix"
                    class="form-control"
                    required
                >

            </div>


            <div class="col-md-4 mb-3">

                <label>
                    Stock
                </label>

                <input
                    type="number"
                    name="stock"
                    class="form-control"
                    required
                >

            </div>


            <div class="col-md-4 mb-3">

                <label>
                    Category
                </label>

                <select
                    name="category_id"
                    class="form-control"
                    required
                >

                    <?php foreach ($categories as $category): ?>

                        <option value="<?= $category['id'] ?>">

                            <?= htmlspecialchars($category['nom']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>


        <div class="mb-4">

            <label>
                Product image
            </label>

            <input
                type="file"
                name="image"
                class="form-control"
                accept="image/jpeg,image/png,image/webp"
                required
            >

        </div>


        <button
            type="submit"
            class="btn btn-primary"
        >
            Add Product
        </button>

        <a
            href="products.php"
            class="btn btn-secondary"
        >
            Cancel
        </a>

    </form>

    </div>
</main>
<script>
const menuToggle=document.querySelector('.admin-menu-toggle');const sidebar=document.querySelector('.admin-sidebar');menuToggle?.addEventListener('click',()=>sidebar.classList.toggle('open'));
</script>
</body>
</html>
*/