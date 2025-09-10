<?php
session_start();
require_once 'conn.php';

// Redirect to login if not logged in
if (!isset($_SESSION['customer_id'])) {
  header("Location: fronend_product.php");
  exit;
}

// Fetch products
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");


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
  <title>📱 Shop Products - PhoneShop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #111;
      color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .navbar {
      background: linear-gradient(90deg, #0d6efd, #0a58ca, #111);
      border-radius: 0 0 15px 15px;
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: bold;
      font-size: 1.5rem;
    }

    .card {
      background: #1a1a1a;
      border-radius: 15px;
      transition: 0.3s;
      color: #fff;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(13, 110, 253, 0.5);
      /* blue shadow */
    }

    .card img {
      height: 200px;
      object-fit: cover;
      border-radius: 15px 15px 0 0;
    }

    .btn-shop {
      background: #0d6efd;
      color: #fff;
      border: none;
      border-radius: 50px;
      transition: 0.3s;
    }

    .btn-shop:hover {
      background: #0a58ca;
      transform: scale(1.05);
    }
    
.footer {
  background: #0d0d0d;
  color: #aaa;
  border-top: 1px solid #222;
}

.footer a {
  color: #0d6efd;
  text-decoration: none;
}

.footer a:hover {
  color: #fff;
  text-decoration: underline;
}

.footer p {
  margin: 0;
}
      
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark p-3">
    <div class="container">
      <a class="navbar-brand" href="#"> PhoneShop</a>
      <div class="ms-auto">
        <span class="me-3">Welcome, <?= htmlspecialchars($_SESSION['customer_name']) ?></span>
        <a href="home_page.php" class="btn btn-outline-light">Logout</a>
        <a href="cart.php" class="btn btn-outline-light">Cart</a>

      </div>
    </div>
  </nav>


  <!-- Products -->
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
    <div class="container">
    <h2 class="text-center mb-5">All Product</h2>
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
                <a href="buy.php?id=<?= $row['product_id'] ?>" class="btn btn-shop w-100">Buy Now</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center">❌ No products found.</p>
      <?php endif; ?>
    </div>
  </div>


  <!-- Footer -->
<footer class="bg-dark text-center text-white p-4 mt-5">
  <p> Follow us:</p>
  <a href="#">Facebook</a>
  <a href="#">Instagram</a>
  <a href="#">Twitter</a>
  <p class="mt-2">&copy; <?= date("Y") ?> PhoneShop. All Rights Reserved.</p>
</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php mysqli_close($conn); ?>