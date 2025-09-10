<?php
session_start();
require_once 'conn.php';

// Redirect to login if not logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

// Initialize cart in session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// =======================
// Handle Add to Cart
// =======================
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity   = intval($_POST['quantity'] ?? 1);
    if ($product_id > 0) {
        // If product already in cart, increase quantity
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        $success = "✅ Product added to cart!";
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

// Count total items in cart
$total_cart_items = array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>📱 Shop Products - PhoneShop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #111; color: #fff; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.navbar { background: linear-gradient(90deg, #0d6efd, #0a58ca, #111); border-radius: 0 0 15px 15px; }
.navbar-brand { color: #fff !important; font-weight: bold; font-size: 1.5rem; }
.card { background: #1a1a1a; border-radius: 15px; transition: 0.3s; color: #fff; }
.card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(13, 110, 253, 0.5); }
.card img { height: 200px; object-fit: cover; border-radius: 15px 15px 0 0; }
.btn-shop { background: #0d6efd; color: #fff; border: none; border-radius: 50px; transition: 0.3s; }
.btn-shop:hover { background: #0a58ca; transform: scale(1.05); }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark p-3">
  <div class="container">
    <a class="navbar-brand" href="#">PhoneShop</a>
    <div class="ms-auto">
      <span class="me-3">Welcome, <?= htmlspecialchars($_SESSION['customer_name']) ?></span>
      <a href="cart.php" class="btn btn-outline-light me-3">Cart (<?= $total_cart_items ?>)</a>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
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

    <!-- Success message -->
    <?php if(isset($success)): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <h2 class="text-center mb-5">All Products</h2>
    <div class="row g-4">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-3">
                    <div class="card h-100 text-center p-2">
                        <?php if ($row['image']): ?>
                            <img src="uploads/<?= $row['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/200x200?text=No+Image" class="card-img-top">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                            <p class="text-muted"><?= htmlspecialchars($row['brand']) ?></p>
                            <p class="fw-bold">$<?= number_format($row['price'], 2) ?></p>
                            <form method="POST">
                                <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">
                                <button type="submit" name="add_to_cart" class="btn btn-shop w-100">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">❌ No products found.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php mysqli_close($conn); ?>
