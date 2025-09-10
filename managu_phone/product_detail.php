<?php
session_start();
require_once 'conn.php';

// Redirect to login if not logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: fronend_product.php");
    exit;
}

// Get product ID
$product_id = intval($_GET['id'] ?? 0);
$product = null;

if ($product_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $product = $res->fetch_assoc();
    }
    $stmt->close();
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart']) && $product) {
    $quantity = intval($_POST['quantity']);
    if ($quantity < 1) $quantity = 1;
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    $success = "✅ Added $quantity item(s) to your cart!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>📦 Product Detail - PhoneShop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#111; color:#fff; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.navbar { background: linear-gradient(90deg,#0d6efd,#0a58ca,#111); border-radius:0 0 15px 15px; }
.navbar-brand { color:#fff !important; font-weight:bold; font-size:1.5rem; }
.card { background:#1a1a1a; color:#fff; border-radius:15px; }
.btn-shop { background:#0d6efd; color:#fff; border:none; border-radius:50px; transition:0.3s; }
.btn-shop:hover { background:#0a58ca; transform:scale(1.05); }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark p-3 mb-4">
    <div class="container">
        <a class="navbar-brand" href="fronend_product.php">PhoneShop</a>
        <div class="ms-auto">
            <span class="me-3">Welcome, <?= htmlspecialchars($_SESSION['customer_name']) ?></span>
            <a href="fronend_product.php" class="btn btn-outline-light me-2">Home</a>
            <a href="cart.php" class="btn btn-outline-light me-2">Cart</a>
            <a href="home_page.php" class="btn btn-outline-light">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <?php if ($product): ?>
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-5">
                <?php if ($product['image']): ?>
                    <img src="uploads/<?= $product['image'] ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($product['name']) ?>">
                <?php else: ?>
                    <img src="https://via.placeholder.com/400x400?text=No+Image" class="img-fluid rounded">
                <?php endif; ?>
            </div>
            <div class="col-md-7">
                <h2><?= htmlspecialchars($product['name']) ?></h2>
                <p class="text-muted"><?= htmlspecialchars($product['brand']) ?></p>
                <p class="fw-bold fs-4">$<?= number_format($product['price'],2) ?></p>
                <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

                <form method="POST" class="d-flex align-items-center gap-2">
                    <input type="number" name="quantity" value="1" min="1" class="form-control" style="width:100px;">
                    <button name="add_to_cart" class="btn btn-shop">Add to Cart</button>
                </form>

                <a href="fronend_product.php" class="btn btn-secondary mt-3">← Back to Shop</a>
            </div>
        </div>
    <?php else: ?>
        <p class="text-center">❌ Product not found. <a href="fronend_product.php">Go back to shop</a></p>
    <?php endif; ?>
</div>
     <div>
        <a href="fronend_product.php">Continue Shopping</a>
        <a href="cart.php" class="btn btn-outline-light me-2">View Cart</a>
        <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
