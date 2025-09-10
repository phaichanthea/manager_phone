<?php
session_start();
require_once 'conn.php';

// Redirect if not logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: fronend_product.php");
    exit;
}

// Initialize cart if empty
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// =======================
// Handle Quantity Update
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantities'] as $product_id => $qty) {
            $qty = intval($qty);
            if ($qty <= 0) {
                unset($_SESSION['cart'][$product_id]);
            } else {
                $_SESSION['cart'][$product_id] = $qty;
            }
        }
        $success = "✅ Cart updated!";
    }

    // Remove single item
    if (isset($_POST['remove_item'])) {
        $product_id = intval($_POST['remove_item']);
        unset($_SESSION['cart'][$product_id]);
        $success = "🗑️ Item removed!";
    }
}

// =======================
// Fetch products in cart
// =======================
$cart_products = [];
$total_price = 0.0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $res = $conn->query("SELECT * FROM products WHERE product_id IN ($ids)");
    while ($row = $res->fetch_assoc()) {
        $row['quantity'] = $_SESSION['cart'][$row['product_id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total_price += $row['subtotal'];
        $cart_products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🛒 Your Cart - PhoneShop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #111; color: #fff; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.card { background: #1a1a1a; color: #fff; }
.navbar { background: linear-gradient(90deg,#0d6efd,#0a58ca,#111); border-radius:0 0 15px 15px; }
.navbar-brand { color:#fff !important; font-weight:bold; font-size:1.5rem; }
.btn-shop { background: #0d6efd; color: #fff; border: none; border-radius: 50px; transition: 0.3s; }
.btn-shop:hover { background: #0a58ca; transform: scale(1.05); }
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
    <h2 class="mb-4 text-center">🛒 Your Cart</h2>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if(!empty($cart_products)): ?>
        <form method="POST">
            <div class="table-responsive">
                <table class="table table-dark table-bordered text-center">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Brand</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_products as $p): ?>
                            <tr>
                                <td>
                                    <?php if($p['image']): ?>
                                        <img src="uploads/<?= $p['image'] ?>" style="width:50px;height:50px;object-fit:cover;border-radius:5px;">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/50x50" style="border-radius:5px;">
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['name']) ?></td>
                                <td><?= htmlspecialchars($p['brand']) ?></td>
                                <td>$<?= number_format($p['price'],2) ?></td>
                                <td>
                                    <input type="number" name="quantities[<?= $p['product_id'] ?>]" value="<?= $p['quantity'] ?>" min="1" class="form-control text-center" style="width:70px;margin:auto;">
                                </td>
                                <td>$<?= number_format($p['subtotal'],2) ?></td>
                                <td>
                                    <button type="submit" name="remove_item" value="<?= $p['product_id'] ?>" class="btn btn-danger btn-sm">X</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Total:</td>
                            <td colspan="2" class="fw-bold">$<?= number_format($total_price,2) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" name="update_cart" class="btn btn-shop">Update Cart</button>
                <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
                <a href="fronend_product.php" class="btn btn-secondary">Continue Shopping</a>
            </div>
        </form>
    <?php else: ?>
        <p class="text-center">🛒 Your cart is empty. <a href="fronend_product.php">Shop now</a></p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
