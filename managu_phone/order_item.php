<?php
require_once 'conn.php'; // Database connection

// =====================
// Variables
// =====================
$order_id = $product_id = $quantity = $price = "";
$success = $error = "";
$edit_id = 0;
$view_item = null;

// =====================
// Handle form submission
// =====================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = intval($_POST['order_id']);
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    // Update
    if (isset($_POST['update'])) {
        $edit_id = intval($_POST['id']);
        $stmt = mysqli_prepare($conn, "UPDATE order_items SET order_id=?, product_id=?, quantity=?, price=?, updated_at=NOW() WHERE order_item_id=?");
        mysqli_stmt_bind_param($stmt, "iiidi", $order_id, $product_id, $quantity, $price, $edit_id);
        if (mysqli_stmt_execute($stmt)) $success = "✅ Order item updated successfully!";
        else $error = "❌ Error: ".mysqli_error($conn);
        mysqli_stmt_close($stmt);
    }

    // Insert
    if (isset($_POST['insert'])) {
        $stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price, created_at, updated_at) VALUES (?,?,?,?,NOW(),NOW())");
        mysqli_stmt_bind_param($stmt, "iiid", $order_id, $product_id, $quantity, $price);
        if (mysqli_stmt_execute($stmt)) $success = "✅ Order item added successfully!";
        else $error = "❌ Error: ".mysqli_error($conn);
        mysqli_stmt_close($stmt);
        $order_id = $product_id = $quantity = $price = "";
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM order_items WHERE order_item_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Edit
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM order_items WHERE order_item_id=?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $order_id = $row['order_id'];
        $product_id = $row['product_id'];
        $quantity = $row['quantity'];
        $price = $row['price'];
    }
    mysqli_stmt_close($stmt);
}

// View
if (isset($_GET['view'])) {
    $view_id = intval($_GET['view']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM order_items WHERE order_item_id=?");
    mysqli_stmt_bind_param($stmt, "i", $view_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) $view_item = $row;
    mysqli_stmt_close($stmt);
}

// Fetch all order items
$result = mysqli_query($conn, "SELECT * FROM order_items ORDER BY order_item_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Items Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #222; color: #fff; }
.card { background-color: #333; color: #fff; }
.table-dark th { background-color: #444; }
</style>
</head>
<body>
<div class="container mt-5">
  <div class="d-flex justify-content-end p-3">
    <a href="logout.php" class="btn btn-danger">Logout</a>
  </div>
<!-- View Order Item -->
<?php if ($view_item): ?>
<div class="card mb-4 shadow-lg text-center">
    <div class="card-body">
        <h2 class="mb-4">📦 View Order Item</h2>
        <p><strong>Order Item ID:</strong> <?= $view_item['order_item_id'] ?></p>
        <p><strong>Order ID:</strong> <?= $view_item['order_id'] ?></p>
        <p><strong>Product ID:</strong> <?= $view_item['product_id'] ?></p>
        <p><strong>Quantity:</strong> <?= $view_item['quantity'] ?></p>
        <p><strong>Price:</strong> $<?= number_format($view_item['price'],2) ?></p>
        <p><strong>Created At:</strong> <?= $view_item['created_at'] ?></p>
        <p><strong>Updated At:</strong> <?= $view_item['updated_at'] ?></p>
        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<?php endif; ?>

<!-- Add / Edit Form -->
<div class="card mb-4 shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4"><?= $edit_id ? "Edit Order Item" : "Add New Order Item" ?></h2>
        <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit_id ?>">
            <div class="mb-3">
                <label>Order ID</label>
                <input type="number" name="order_id" class="form-control" value="<?= $order_id ?>" required>
            </div>
            <div class="mb-3">
                <label>Product ID</label>
                <input type="number" name="product_id" class="form-control" value="<?= $product_id ?>" required>
            </div>
            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" value="<?= $quantity ?>" required>
            </div>
            <div class="mb-3">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= $price ?>" required>
            </div>
            <button type="submit" name="<?= $edit_id ? 'update' : 'insert' ?>" class="btn btn-<?= $edit_id ? 'primary' : 'success' ?> w-100">
                <?= $edit_id ? "Update Order Item" : "Add Order Item" ?>
            </button>
            <?php if ($edit_id): ?>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary w-100 mt-2">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Order Items Table -->
<div class="card shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4">Order Items List</h2>
        <div class="mb-3 text-center">
            <!-- Admin Navigation Buttons -->
            <a href="customers.php" class="btn btn-secondary">Manage Customers</a>
            <a href="orders.php" class="btn btn-secondary">Manage Orders</a>
            <a href="product.php" class="btn btn-secondary">Manage Products</a>
            <a href="category.php" class="btn btn-secondary">Manage Categories</a>
            <a href="admin_insert.php" class="btn btn-secondary">Manage Users</a>
            <a href="payments.php" class="btn btn-secondary">Manage Payments</a>

        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Order Item ID</th>
                        <th>Order ID</th>
                        <th>Product ID</th>
                        <th>Quantity</th>
                        <th>Price ($)</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['order_item_id'] ?></td>
                            <td><?= $row['order_id'] ?></td>
                            <td><?= $row['product_id'] ?></td>
                            <td><?= $row['quantity'] ?></td>
                            <td>$<?= number_format($row['price'],2) ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td><?= $row['updated_at'] ?></td>
                            <td>
                                <a href="?view=<?= $row['order_item_id'] ?>" class="btn btn-sm btn-info">View</a>
                                <a href="?edit=<?= $row['order_item_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="?delete=<?= $row['order_item_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8">No order items found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
</body>
</html>

<?php mysqli_close($conn); ?>
