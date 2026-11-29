<?php
session_start();
require_once "auth.php";
require_once "../config/database.php";


// =========================
// GET PRODUCT ID
// =========================

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: products.php");
    exit;
}


// =========================
// GET CATEGORIES
// =========================

$categoryStmt = $pdo->query("
    SELECT id, nom
    FROM categories
    ORDER BY nom ASC
");

$categories = $categoryStmt->fetchAll();


// =========================
// GET PRODUCT
// =========================

$stmt = $pdo->prepare("
    SELECT *
    FROM products
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$product = $stmt->fetch();


if (!$product) {
    header("Location: products.php");
    exit;
}


// =========================
// UPDATE PRODUCT
// =========================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');

    $description = trim(
        $_POST['description'] ?? ''
    );

    $prix = (float) ($_POST['prix'] ?? 0);

    $stock = (int) ($_POST['stock'] ?? 0);

    $category_id = (int) (
        $_POST['category_id'] ?? 0
    );

    $actif = isset($_POST['actif']) ? 1 : 0;


    // =========================
    // VALIDATION
    // =========================

    if (
        $nom === '' ||
        $prix < 0 ||
        $stock < 0 ||
        $category_id <= 0
    ) {

        $error = "Please fill all required fields correctly.";

    } else {

        // =========================
        // IMAGE
        // =========================

        $imageName = $product['image'];


        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] === UPLOAD_ERR_OK
        ) {

            $allowedExtensions = [
                'jpg',
                'jpeg',
                'png',
                'webp'
            ];


            $extension = strtolower(
                pathinfo(
                    $_FILES['image']['name'],
                    PATHINFO_EXTENSION
                )
            );


            if (in_array(
                $extension,
                $allowedExtensions
            )) {

                $newImageName =
                    uniqid('product_')
                    . '.'
                    . $extension;


                $uploadDir =
                    "../client/assets/images/products/";


                if (!is_dir($uploadDir)) {

                    mkdir(
                        $uploadDir,
                        0777,
                        true
                    );
                }


                $uploadPath =
                    $uploadDir
                    . $newImageName;


                if (
                    move_uploaded_file(
                        $_FILES['image']['tmp_name'],
                        $uploadPath
                    )
                ) {

                    // Delete old image
                    if (
                        !empty($product['image']) &&
                        file_exists(
                            $uploadDir
                            . $product['image']
                        )
                    ) {

                        unlink(
                            $uploadDir
                            . $product['image']
                        );
                    }


                    $imageName = $newImageName;
                }
            }
        }


        // =========================
        // UPDATE DATABASE
        // =========================

        $update = $pdo->prepare("
            UPDATE products
            SET
                nom = ?,
                description = ?,
                prix = ?,
                stock = ?,
                category_id = ?,
                image = ?,
                actif = ?
            WHERE id = ?
        ");


        $update->execute([

            $nom,

            $description,

            $prix,

            $stock,

            $category_id,

            $imageName,

            $actif,

            $id

        ]);


        header(
            "Location: products.php?success=updated"
        );

        exit;
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Edit Product - ZACK Admin
    </title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/admin.css?v=<?= filemtime(__DIR__ . '/assets/css/admin.css') ?>">

</head>


<body>

<?php require_once "components/navbar.php"; ?>
<?php require_once "components/sidebar.php"; ?>

<main class="admin-page">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            Edit Product
        </h2>


        <a
            href="products.php"
            class="btn btn-outline-secondary"
        >
            Back to Products
        </a>

    </div>


    <?php if (isset($error)): ?>

        <div class="alert alert-danger">

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <div class="card shadow-sm border-0">

        <div class="card-body p-4">


            <form
                method="POST"
                enctype="multipart/form-data"
            >


                <!-- NAME -->

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Product Name
                    </label>

                    <input
                        type="text"
                        name="nom"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $product['nom']
                        ) ?>"
                        required
                    >

                </div>


                <!-- DESCRIPTION -->

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="5"
                    ><?= htmlspecialchars(
                        $product['description']
                    ) ?></textarea>

                </div>


                <div class="row">


                    <!-- PRICE -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Price (DH)
                        </label>

                        <input
                            type="number"
                            name="prix"
                            class="form-control"
                            step="0.01"
                            min="0"
                            value="<?= htmlspecialchars(
                                $product['prix']
                            ) ?>"
                            required
                        >

                    </div>


                    <!-- STOCK -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-bold">
                            Stock
                        </label>

                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            min="0"
                            value="<?= htmlspecialchars(
                                $product['stock']
                            ) ?>"
                            required
                        >

                    </div>


                </div>


                <!-- CATEGORY -->

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Category
                    </label>

                    <select
                        name="category_id"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Category
                        </option>


                        <?php foreach (
                            $categories
                            as $category
                        ): ?>

                            <option
                                value="<?= $category['id'] ?>"
                                <?= $category['id']
                                    == $product['category_id']
                                    ? 'selected'
                                    : ''
                                ?>
                            >

                                <?= htmlspecialchars(
                                    $category['nom']
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- CURRENT IMAGE -->

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        Current Image
                    </label>


                    <?php if (
                        !empty($product['image'])
                    ): ?>

                        <div class="mb-3">

                            <img
                                src="../client/assets/images/products/<?= htmlspecialchars(
                                    $product['image']
                                ) ?>"
                                alt="Product"
                                width="150"
                                height="150"
                                class="border rounded p-2"
                                style="object-fit: contain;"
                            >

                        </div>

                    <?php endif; ?>


                    <label class="form-label">
                        Change Image
                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="text-muted">
                        JPG, JPEG, PNG or WEBP
                    </small>

                </div>

                <!-- ACTIVE -->

                <div class="form-check mb-4">
                    <input
                        type="checkbox"
                        name="actif"
                        class="form-check-input"
                        id="activeProduct"
                        <?= $product['actif']
                            ? 'checked'
                            : ''
                        ?>
                    >
                    <label
                        class="form-check-label"
                        for="activeProduct"
                    >
                        Product Active
                    </label>

                </div>

                <!-- BUTTONS -->
                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Update Product
                    </button>

                    <a
                        href="products.php"
                        class="btn btn-secondary"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>


</body>

</html>