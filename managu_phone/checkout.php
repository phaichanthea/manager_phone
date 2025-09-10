<?php
session_start();
require_once 'conn.php';

// Redirect if not logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: fronend_product.php");
    exit;
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Fetch products in cart
$cart_products = [];
$total_price = 0.0;

$ids = implode(',', array_keys($_SESSION['cart']));
$res = $conn->query("SELECT * FROM products WHERE product_id IN ($ids)");
while ($row = $res->fetch_assoc()) {
    $row['quantity'] = $_SESSION['cart'][$row['product_id']];
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total_price += $row['subtotal'];
    $cart_products[] = $row;
}

// Handle checkout submission
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $customer_name = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $customer_address = trim($_POST['customer_address']);
    $customer_phone = trim($_POST['customer_phone']);

 // Step 2: Loop through products and insert into a separate order_items table
$stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
foreach ($cart_products as $p) {
    $stmt_item->bind_param("iidi", $order_id, $p['product_id'], $p['quantity'], $p['price']);
    $stmt_item->execute();
}
$stmt_item->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<div><a href="fronend_product.php">Continue Shopping</a></div>
<title>Checkout - PhoneShop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #111; color: #fff; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.card { background: #1a1a1a; color: #fff; border-radius:15px; }
.btn-shop { background: #0d6efd; color: #fff; border: none; border-radius: 50px; }
.btn-shop:hover { background: #0a58ca; transform: scale(1.05); }
</style>
</head>
<body>

<div class="container py-5">
<h2 class="mb-4 text-center">🛒 Checkout</h2>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<?php if(!empty($cart_products)): ?>
<div class="card mb-4 p-3">
<h4>Order Summary</h4>
<table class="table table-dark table-bordered text-center">
<thead>
<tr>
<th>Name</th><th>Price</th><th>Quantity</th><th>Subtotal</th>
</tr>
</thead>
<tbody>
<?php foreach($cart_products as $p): ?>
<tr>
<td><?= htmlspecialchars($p['name']) ?></td>
<td>$<?= number_format($p['price'],2) ?></td>
<td><?= $p['quantity'] ?></td>
<td>$<?= number_format($p['subtotal'],2) ?></td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3" class="text-end fw-bold">Total:</td>
<td class="fw-bold">$<?= number_format($total_price,2) ?></td>
</tr>
</tbody>
</table>
</div>

<div class="card p-3">
<h4>Customer Details</h4>
<form method="POST">
<div class="mb-3">
<input type="text" name="customer_name" class="form-control" placeholder="Your Name" required>
</div>
<div class="mb-3">
<input type="email" name="customer_email" class="form-control" placeholder="Your Email" required>
</div>
<div class="mb-3">
<textarea name="customer_address" class="form-control" placeholder="Your Address" required></textarea>
</div>
<div class="mb-3">
<input type="text" name="customer_phone" class="form-control" placeholder="Your Phone" required>
</div>
<button name="checkout" class="btn btn-shop w-100">Place Order</button>
<a href="cart.php" class="btn btn-secondary w-100 mt-2">Back to Cart</a>
</form>
</div>

<?php else: ?>
<p class="text-center"> Your cart is empty. <a href="fronend_product.php">Shop now</a></p>
<?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
