<?php
session_start();
require_once "auth.php";
require_once "../config/database.php";

$categories = $pdo->query("SELECT * FROM categories ORDER BY nom ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix = (float) ($_POST['prix'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 0);
    $categoryId = (int) ($_POST['category_id'] ?? 0);

    if ($nom === '' || $prix < 0 || $stock < 0 || $categoryId < 1) {
        $productMessage = 'Please complete all required product fields.';
        $productMessageType = 'error';
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $productMessage = 'Please select a product image.';
        $productMessageType = 'error';
    } else {
        $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['image']['tmp_name']);

        if (!isset($allowedTypes[$mime]) || $_FILES['image']['size'] > 3 * 1024 * 1024) {
            $productMessage = 'Use a JPG, PNG or WEBP image smaller than 3 MB.';
            $productMessageType = 'error';
        } else {
            $directory = __DIR__ . '/../client/assets/images/products';
            if (!is_dir($directory)) mkdir($directory, 0777, true);

            $imageName = uniqid('product_') . '.' . $allowedTypes[$mime];
            if (move_uploaded_file($_FILES['image']['tmp_name'], $directory . '/' . $imageName)) {
                $insert = $pdo->prepare("INSERT INTO products (nom, description, prix, stock, category_id, image, actif) VALUES (?, ?, ?, ?, ?, ?, 1)");
                $insert->execute([$nom, $description, $prix, $stock, $categoryId, $imageName]);
                $productMessage = 'Product added successfully.';
                $productMessageType = 'success';
            } else {
                $productMessage = 'Unable to upload the product image.';
                $productMessageType = 'error';
            }
        }
    }
}

$stmt = $pdo->query("
    SELECT products.*, categories.nom AS category_name
    FROM products
    LEFT JOIN categories
    ON products.category_id = categories.id
    ORDER BY products.id DESC
");

$products = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Admin - Products</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/admin.css?v=<?= filemtime(__DIR__ . '/assets/css/admin.css') ?>">

</head>

<body>

<?php require_once "components/navbar.php"; ?>
<?php require_once "components/sidebar.php"; ?>


<main class="admin-page">

    <header class="admin-page-header">
        <div><h1>Products</h1><p>Manage catalog, stock and visibility.</p></div>

        <button type="button" class="admin-action-button" data-admin-modal="addProductModal"><i class="bi bi-plus-lg"></i>Add product</button>
    </header>

    <?php if (!empty($productMessage)): ?>
      <div class="admin-alert <?= $productMessageType === 'error' ? 'admin-alert-error' : '' ?>" role="alert">
        <i class="bi <?= $productMessageType === 'error' ? 'bi-exclamation-circle' : 'bi-check-circle' ?>"></i>
        <span><?= htmlspecialchars($productMessage) ?></span>
      </div>
    <?php endif; ?>

    <section class="admin-product-filters admin-card">
      <div class="admin-filter-search">
        <i class="bi bi-search"></i>
        <input type="search" id="productSearch" class="admin-filter-input" placeholder="Search products">
      </div>
      <select id="productCategoryFilter" class="admin-filter-select">
        <option value="">All categories</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['nom']) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="productStockFilter" class="admin-filter-select">
        <option value="">All stock</option>
        <option value="in">In stock</option>
        <option value="low">Low stock</option>
        <option value="out">Out of stock</option>
      </select>
      <button type="button" id="resetProductFilters" class="admin-secondary-button"><i class="bi bi-arrow-counterclockwise"></i>Reset</button>
    </section>

    <div class="admin-card admin-table-card">
        <div class="admin-table-wrap">


    <div class="table-responsive">

        <table class="admin-table admin-products-table table align-middle">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>

                </tr>

            </thead>


            <tbody>

            <?php foreach ($products as $product): ?>

                <tr data-name="<?= htmlspecialchars(strtolower($product['nom']), ENT_QUOTES, 'UTF-8') ?>" data-category-id="<?= (int) $product['category_id'] ?>" data-stock-state="<?= (int) $product['stock'] > 10 ? 'in' : ((int) $product['stock'] > 0 ? 'low' : 'out') ?>">

                    <td class="admin-product-id">
                        #<?= str_pad((string) $product['id'], 3, '0', STR_PAD_LEFT) ?>
                    </td>

                    <td>
                        <div class="admin-product-image">
                            <img
                                src="../client/assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['nom']) ?>"
                            >
                        </div>
                    </td>

                    <td>
                        <strong class="admin-product-name"><?= htmlspecialchars($product['nom']) ?></strong>
                        <?php if ((int) $product['actif'] === 0): ?>
                            <span class="admin-product-hidden">Hidden</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($product['category_name'] ?? 'N/A') ?>
                    </td>

                    <td>
                        <?= number_format($product['prix'], 2) ?> DH
                    </td>

                    <td>
                        <?php if ((int) $product['stock'] > 10): ?>
                            <span class="admin-stock admin-stock-in"><span></span><?= (int) $product['stock'] ?> in stock</span>
                        <?php elseif ((int) $product['stock'] > 0): ?>
                            <span class="admin-stock admin-stock-low"><span></span><?= (int) $product['stock'] ?> low stock</span>
                        <?php else: ?>
                            <span class="admin-stock admin-stock-out"><span></span>Out of stock</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="admin-table-actions">
                            <a href="edit-product.php?id=<?= $product['id'] ?>" class="admin-icon-button admin-icon-edit" title="Edit product" aria-label="Edit <?= htmlspecialchars($product['nom']) ?>">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="product-delete.php?id=<?= $product['id'] ?>" class="admin-icon-button admin-icon-delete" title="Delete product" aria-label="Delete <?= htmlspecialchars($product['nom']) ?>" onclick="return confirm('Delete this product?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

        </div>
    </div>
</main>

<div class="admin-modal" id="addProductModal" aria-hidden="true">
  <div class="admin-modal-backdrop" data-close-modal></div>
  <section class="admin-modal-panel" role="dialog" aria-modal="true" aria-labelledby="addProductTitle">
    <header class="admin-modal-header">
      <div><span class="admin-modal-kicker">Catalog</span><h2 id="addProductTitle">Add product</h2></div>
      <button type="button" class="admin-modal-close" data-close-modal aria-label="Close"><i class="bi bi-x-lg"></i></button>
    </header>
    <form method="POST" enctype="multipart/form-data" class="admin-modal-form">
      <div class="admin-form-grid">
        <div class="admin-form-group full"><label>Product name</label><input class="admin-form-control" name="nom" required></div>
        <div class="admin-form-group full"><label>Description</label><textarea class="admin-form-control" name="description" rows="4"></textarea></div>
        <div class="admin-form-group"><label>Price (DH)</label><input class="admin-form-control" type="number" name="prix" step="0.01" min="0" required></div>
        <div class="admin-form-group"><label>Stock</label><input class="admin-form-control" type="number" name="stock" min="0" required></div>
        <div class="admin-form-group full"><label>Category</label><select class="admin-form-control" name="category_id" required><option value="">Select category</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>"><?= htmlspecialchars($category['nom']) ?></option><?php endforeach; ?></select></div>
        <div class="admin-form-group full"><label>Product image</label><input class="admin-form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp" required></div>
      </div>
      <div class="admin-modal-actions"><button type="button" class="admin-secondary-button" data-close-modal>Cancel</button><button type="submit" class="admin-action-button"><i class="bi bi-plus-lg"></i>Add product</button></div>
    </form>
  </section>
</div>

<script>
const menuToggle=document.querySelector('.admin-menu-toggle');const sidebar=document.querySelector('.admin-sidebar');menuToggle?.addEventListener('click',()=>sidebar.classList.toggle('open'));

const modal=document.querySelector('#addProductModal');
document.querySelector('[data-admin-modal="addProductModal"]')?.addEventListener('click',()=>modal?.classList.add('open'));
document.querySelectorAll('#addProductModal [data-close-modal]').forEach(control=>control.addEventListener('click',()=>modal?.classList.remove('open')));

const searchInput=document.querySelector('#productSearch');
const categoryFilter=document.querySelector('#productCategoryFilter');
const stockFilter=document.querySelector('#productStockFilter');
const resetButton=document.querySelector('#resetProductFilters');
const productRows=[...document.querySelectorAll('.admin-products-table tbody tr')];

function filterProducts(){
  const search=searchInput?.value.trim().toLowerCase()||'';
  const category=categoryFilter?.value||'';
  const stock=stockFilter?.value||'';
  productRows.forEach(row=>{
    const matchesSearch=!search||(row.dataset.name||'').includes(search);
    const matchesCategory=!category || (row.dataset.categoryId||'') === category;
    const matchesStock=!stock || (row.dataset.stockState||'') === stock;
    row.hidden=!(matchesSearch&&matchesCategory&&matchesStock);
  });
}

searchInput?.addEventListener('input',filterProducts);
categoryFilter?.addEventListener('change',filterProducts);
stockFilter?.addEventListener('change',filterProducts);
resetButton?.addEventListener('click',()=>{if(searchInput)searchInput.value='';if(categoryFilter)categoryFilter.value='';if(stockFilter)stockFilter.value='';filterProducts();});
</script>
</body>
</html>