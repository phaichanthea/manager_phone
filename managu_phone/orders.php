<?php
require_once 'conn.php'; // Database connection

// =====================
// Variables
// =====================
$customer_id = $total = $status = "";
$success = $error = "";
$edit_id = 0;
$view_order = null;

// =====================
// Handle form submission
// =====================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = intval($_POST['customer_id']);
    $total = floatval($_POST['total']);
    $status = trim($_POST['status']);

    // Update
    if (isset($_POST['update'])) {
        $edit_id = intval($_POST['id']);
        $stmt = mysqli_prepare($conn, "UPDATE orders SET customer_id=?, total=?, status=?, updated_at=NOW() WHERE order_id=?");
        mysqli_stmt_bind_param($stmt, "idsi", $customer_id, $total, $status, $edit_id);
        if (mysqli_stmt_execute($stmt)) $success = "✅ Order updated successfully!";
        else $error = "❌ Error: ".mysqli_error($conn);
        mysqli_stmt_close($stmt);
    }

    // Insert
    if (isset($_POST['insert'])) {
        $stmt = mysqli_prepare($conn, "INSERT INTO orders (customer_id, total, status, created_at, updated_at) VALUES (?,?,?,NOW(),NOW())");
        mysqli_stmt_bind_param($stmt, "ids", $customer_id, $total, $status);
        if (mysqli_stmt_execute($stmt)) $success = "✅ Order added successfully!";
        else $error = "❌ Error: ".mysqli_error($conn);
        mysqli_stmt_close($stmt);
        $customer_id = $total = $status = "";
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM orders WHERE order_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Edit
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE order_id=?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $customer_id = $row['customer_id'];
        $total = $row['total'];
        $status = $row['status'];
    }
    mysqli_stmt_close($stmt);
}

// View
if (isset($_GET['view'])) {
    $view_id = intval($_GET['view']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE order_id=?");
    mysqli_stmt_bind_param($stmt, "i", $view_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) $view_order = $row;
    mysqli_stmt_close($stmt);
}

// Fetch all orders
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Management</title>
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
<!-- View Order -->
<?php if ($view_order): ?>
<div class="card mb-4 shadow-lg text-center">
    <div class="card-body">
        <h2 class="mb-4">🛒 View Order</h2>
        <p><strong>Order ID:</strong> <?= $view_order['order_id'] ?></p>
        <p><strong>Customer ID:</strong> <?= $view_order['customer_id'] ?></p>
        <p><strong>Total:</strong> $<?= number_format($view_order['total'],2) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($view_order['status']) ?></p>
        <p><strong>Created At:</strong> <?= $view_order['created_at'] ?></p>
        <p><strong>Updated At:</strong> <?= $view_order['updated_at'] ?></p>
        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<?php endif; ?>

<!-- Add / Edit Form -->
<div class="card mb-4 shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4"><?= $edit_id ? "Edit Order" : "Add New Order" ?></h2>
        <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit_id ?>">
            <div class="mb-3">
                <label>Customer ID</label>
                <input type="number" name="customer_id" class="form-control" value="<?= $customer_id ?>" required>
            </div>
            <div class="mb-3">
                <label>Total ($)</label>
                <input type="number" step="0.01" name="total" class="form-control" value="<?= $total ?>" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <input type="text" name="status" class="form-control" value="<?= htmlspecialchars($status) ?>" required>
            </div>
            <button type="submit" name="<?= $edit_id ? 'update' : 'insert' ?>" class="btn btn-<?= $edit_id ? 'primary' : 'success' ?> w-100">
                <?= $edit_id ? "Update Order" : "Add Order" ?>
            </button>
            <?php if ($edit_id): ?>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary w-100 mt-2">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="card shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4">Orders List</h2>
         <div class="mb-3 text-center">
            <!-- Admin Navigation Buttons -->
            <a href="customers.php" class="btn btn-secondary">Manage Customers</a>
            <a href="order_item.php" class="btn btn-secondary">Manage Order Items</a>
            <a href="product.php" class="btn btn-secondary">Manage Products</a>
            <a href="category.php" class="btn btn-secondary">Manage Categories</a>
            <a href="admin_insert.php" class="btn btn-secondary">Manage Users</a>
            <a href="payments.php" class="btn btn-secondary">Manage Payments</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer ID</th>
                        <th>Total ($)</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['order_id'] ?></td>
                            <td><?= $row['customer_id'] ?></td>
                            <td>$<?= number_format($row['total'],2) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td><?= $row['updated_at'] ?></td>
                            <td>
                                <a href="?view=<?= $row['order_id'] ?>" class="btn btn-sm btn-info">View</a>
                                <a href="?edit=<?= $row['order_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="?delete=<?= $row['order_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7">No orders found.</td></tr>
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
