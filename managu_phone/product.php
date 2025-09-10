<?php
// =======================
// Database Connection
// =======================
require_once "conn.php";

// =======================
// Variables
// =======================
$product_id = $category_id = $name = $brand = $price = $description = $image = "";
$success = $error = "";
$search = "";
$result = null;
$view_product = null;

// =======================
// Handle Add / Update
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = intval($_POST['category_id']);
    $name        = trim($_POST['name']);
    $brand       = trim($_POST['brand']);
    $price       = floatval($_POST['price']);
    $description = trim($_POST['description']);
    $product_id  = intval($_POST['product_id'] ?? 0);

    // Handle Image Upload
    $uploaded_image = $_POST['existing_image'] ?? "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $dir = "uploads/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
            $newname = uniqid() . "." . $ext;
            $target = $dir . $newname;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $uploaded_image = $newname;
            }
        }
    }

    if ($product_id > 0) {
        // Update
        $sql = "UPDATE products 
                SET category_id=?, name=?, brand=?, price=?, description=?, image=?, updated_at=NOW()
                WHERE product_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issdssi", $category_id, $name, $brand, $price, $description, $uploaded_image, $product_id);
        $stmt->execute();
        $success = "✅ Product updated!";
    } else {
        // Insert
        $sql = "INSERT INTO products (category_id, name, brand, price, description, image, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issdss", $category_id, $name, $brand, $price, $description, $uploaded_image);
        $stmt->execute();
        $success = "✅ Product added!";
    }
}

// =======================
// Handle Delete
// =======================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image FROM products WHERE product_id=$id");
    if ($res && $row = $res->fetch_assoc()) {
        if (!empty($row['image']) && file_exists("uploads/".$row['image'])) {
            unlink("uploads/".$row['image']);
        }
    }
    $conn->query("DELETE FROM products WHERE product_id=$id");
    $success = "🗑️ Product deleted!";
}

// =======================
// Handle Edit
// =======================
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM products WHERE product_id=$id");
    if ($row = $res->fetch_assoc()) {
        $product_id  = $row['product_id'];
        $category_id = $row['category_id'];
        $name        = $row['name'];
        $brand       = $row['brand'];
        $price       = $row['price'];
        $description = $row['description'];
        $image       = $row['image'];
    }
}

// =======================
// Handle View
// =======================
if (isset($_GET['view'])) {
    $id = intval($_GET['view']);
    $res = $conn->query("SELECT * FROM products WHERE product_id=$id");
    if ($row = $res->fetch_assoc()) {
        $view_product = $row;
    }
}

// =======================
// Handle Search
// =======================
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $conn->prepare(
        "SELECT * FROM products 
         WHERE name LIKE CONCAT('%', ?, '%') 
            OR brand LIKE CONCAT('%', ?, '%') 
         ORDER BY created_at DESC"
    );
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Product Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#000; color:#fff; }
img.thumb { width:50px; height:50px; object-fit:cover; border-radius:5px; }
.card { background:#111; color:#fff; }
.table { color:#fff; }
.table td, .table th { vertical-align:middle; }
.btn-search { color:#fff; }
</style>
</head>
<body>
<div class="container my-5">

<h2 class="mb-4 text-white">📦 Product Management</h2>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<!-- Search -->
<form class="row g-3 mb-4" method="GET">
    <div class="col-auto">
        <input type="text" class="form-control" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary btn-search">Search</button>
        <a href="?" class="btn btn-secondary">Reset</a>
    </div>
</form>

<!-- Add/Edit Form -->
<div class="card mb-4">
    <div class="card-header"><?= $product_id ? "Edit Product" : "Add Product" ?></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($image) ?>">
            <div class="row mb-3">
                <div class="col">
                    <input type="number" name="category_id" class="form-control" placeholder="Category ID" value="<?= $category_id ?>" required>
                </div>
                <div class="col">
                    <input type="text" name="name" class="form-control" placeholder="Product Name" value="<?= htmlspecialchars($name) ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <input type="text" name="brand" class="form-control" placeholder="Brand" value="<?= htmlspecialchars($brand) ?>" required>
                </div>
                <div class="col">
                    <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" value="<?= $price ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <input type="file" name="image" class="form-control">
                <?php if ($image): ?>
                    <img src="uploads/<?= $image ?>" class="thumb mt-2">
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <textarea name="description" class="form-control" placeholder="Description"><?= htmlspecialchars($description) ?></textarea>
            </div>
            <button class="btn btn-success"><?= $product_id ? "Update" : "Add" ?></button>
            <?php if ($product_id): ?>
                <a href="?" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Product Table -->
<div class="card mb-4">
    <div class="card-body">
        <h3 class="mb-3">All Products</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-dark">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['product_id'] ?></td>
                            <td><?= $row['category_id'] ?></td>
                            <td><?php if ($row['image']): ?><img src="uploads/<?= $row['image'] ?>" class="thumb"><?php endif; ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['brand']) ?></td>
                            <td>$<?= number_format($row['price'],2) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td><?= $row['updated_at'] ?></td>
                            <td>
                                <a href="?view=<?= $row['product_id'] ?>" class="btn btn-sm btn-info">View</a>
                                <a href="?edit=<?= $row['product_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="?delete=<?= $row['product_id'] ?>" onclick="return confirm('Delete this product?')" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="10" class="text-center">No products found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- View Product -->
<?php if ($view_product): ?>
<div class="card">
    <div class="card-header">Product Details</div>
    <div class="card-body">
        <h4><?= htmlspecialchars($view_product['name']) ?> (<?= htmlspecialchars($view_product['brand']) ?>)</h4>
        <p><strong>Category ID:</strong> <?= $view_product['category_id'] ?></p>
        <p><strong>Price:</strong> $<?= number_format($view_product['price'],2) ?></p>
        <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($view_product['description'])) ?></p>
        <?php if ($view_product['image']): ?>
            <img src="uploads/<?= $view_product['image'] ?>" style="max-width:200px;border-radius:10px;">
        <?php endif; ?>
        <p class="mt-3"><a href="?" class="btn btn-light">Close</a></p>
    </div>
</div>
<?php endif; ?>

</div>
</body>
</html>
<?php $conn->close(); ?>
