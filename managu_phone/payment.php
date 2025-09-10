<?php
// =====================
// Database connection
// =====================
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'ecommerce_system';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// =====================
// Auto create payments table if not exists
// =====================
$table_sql = "CREATE TABLE IF NOT EXISTS payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_mathod VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_startus VARCHAR(50) NOT NULL,
    payment_date DATETIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (!mysqli_query($conn, $table_sql)) {
    die("Table creation failed: " . mysqli_error($conn));
}

// =====================
// Variables
// =====================
$order_id = $payment_mathod = $payment_startus = "";
$amount = 0.0;
$payment_date = "";
$success = $error = "";
$edit_id = 0;
$view_payment = null;

// =====================
// DELETE
// =====================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM payments WHERE payment_id=?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $success = "✅ Payment deleted successfully!";
        header("Location: ".$_SERVER['PHP_SELF']."?success_msg=".urlencode($success));
        exit;
    }
}

// =====================
// EDIT
// =====================
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM payments WHERE payment_id=?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $order_id = $row['order_id'];
            $payment_mathod = $row['payment_mathod'];
            $amount = $row['amount'];
            $payment_startus = $row['payment_startus'];
            $payment_date = $row['payment_date'];
        }
        mysqli_stmt_close($stmt);
    }
}

// =====================
// VIEW
// =====================
if (isset($_GET['view'])) {
    $view_id = intval($_GET['view']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM payments WHERE payment_id=?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $view_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $view_payment = $row;
        }
        mysqli_stmt_close($stmt);
    }
}

// =====================
// INSERT / UPDATE
// =====================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = intval($_POST['order_id']);
    $payment_mathod = trim($_POST['payment_mathod']);
    $payment_startus = trim($_POST['payment_startus']);
    $amount = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'] ?? date('Y-m-d H:i:s');

    // UPDATE
    if (isset($_POST['update'])) {
        $edit_id = intval($_POST['id']);
        $stmt = mysqli_prepare($conn, "UPDATE payments SET order_id=?, payment_mathod=?, amount=?, payment_startus=?, payment_date=?, updated_at=NOW() WHERE payment_id=?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isdsdi", $order_id, $payment_mathod, $amount, $payment_startus, $payment_date, $edit_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $success = "✅ Payment updated successfully!";
            header("Location: ".$_SERVER['PHP_SELF']."?success_msg=".urlencode($success));
            exit;
        } else {
            $error = "❌ Prepare failed: " . mysqli_error($conn);
        }
    }

    // INSERT
    if (isset($_POST['insert'])) {
        $stmt = mysqli_prepare($conn, "INSERT INTO payments (order_id, payment_mathod, amount, payment_startus, payment_date) VALUES (?,?,?,?,?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isdds", $order_id, $payment_mathod, $amount, $payment_startus, $payment_date);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $success = "✅ Payment added successfully!";
            header("Location: ".$_SERVER['PHP_SELF']."?success_msg=".urlencode($success));
            exit;
        } else {
            $error = "❌ Prepare failed: " . mysqli_error($conn);
        }
    }
}

// =====================
// FETCH ALL
// =====================
$result = mysqli_query($conn, "SELECT * FROM payments ORDER BY payment_id DESC");
if (!$result) die("Query failed: " . mysqli_error($conn));

// Handle success/error messages
if (isset($_GET['success_msg'])) $success = htmlspecialchars($_GET['success_msg']);
if (isset($_GET['error_msg'])) $error = htmlspecialchars($_GET['error_msg']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payments Management</title>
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
<!-- VIEW -->
<?php if ($view_payment): ?>
<div class="card mb-4 shadow-lg text-center">
    <div class="card-body">
        <h2 class="mb-4">💳 View Payment</h2>
        <p><strong>Payment ID:</strong> <?= htmlspecialchars($view_payment['payment_id']) ?></p>
        <p><strong>Order ID:</strong> <?= htmlspecialchars($view_payment['order_id']) ?></p>
        <p><strong>Payment Mathod:</strong> <?= htmlspecialchars($view_payment['payment_mathod']) ?></p>
        <p><strong>Amount:</strong> $<?= number_format($view_payment['amount'], 2) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($view_payment['payment_startus']) ?></p>
        <p><strong>Payment Date:</strong> <?= htmlspecialchars($view_payment['payment_date']) ?></p>
        <p><strong>Created At:</strong> <?= htmlspecialchars($view_payment['created_at']) ?></p>
        <p><strong>Updated At:</strong> <?= htmlspecialchars($view_payment['updated_at']) ?></p>
        <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<?php endif; ?>

<!-- FORM -->
<div class="card mb-4 shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4"><?= $edit_id ? "Edit Payment" : "Add New Payment" ?></h2>
        <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($edit_id) ?>">
            <div class="mb-3">
                <label>Order ID</label>
                <input type="number" name="order_id" class="form-control" value="<?= htmlspecialchars($order_id) ?>" required>
            </div>
            <div class="mb-3">
                <label>Payment Mathod</label>
                <input type="text" name="payment_mathod" class="form-control" value="<?= htmlspecialchars($payment_mathod) ?>" required>
            </div>
            <div class="mb-3">
                <label>Amount ($)</label>
                <input type="number" step="0.01" name="amount" class="form-control" value="<?= htmlspecialchars($amount) ?>" required>
            </div>
            <div class="mb-3">
                <label>Payment Startus</label>
                <input type="text" name="payment_startus" class="form-control" value="<?= htmlspecialchars($payment_startus) ?>" required>
            </div>
            <div class="mb-3">
                <label>Payment Date</label>
                <input type="datetime-local" name="payment_date" class="form-control" value="<?= isset($payment_date) ? date('Y-m-d\TH:i', strtotime($payment_date)) : '' ?>" required>
            </div>
            <button type="submit" name="<?= $edit_id ? 'update' : 'insert' ?>" class="btn btn-<?= $edit_id ? 'primary' : 'success' ?> w-100">
                <?= $edit_id ? "Update Payment" : "Add Payment" ?>
            </button>
            <?php if ($edit_id): ?>
            <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="btn btn-secondary w-100 mt-2">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- TABLE -->
<div class="card shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4">Payments List</h2>
          <div class="mb-3 text-center">
            <!-- Admin Navigation Buttons -->
            <a href="customers.php" class="btn btn-secondary">Manage Customers</a>
            <a href="order_item.php" class="btn btn-secondary">Manage Order Items</a>
            <a href="product.php" class="btn btn-secondary">Manage Products</a>
            <a href="category.php" class="btn btn-secondary">Manage Categories</a>
            <a href="admin_insert.php" class="btn btn-secondary">Manage Users</a>
            <a href="orders.php" class="btn btn-secondary">Manage Orders</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Payment ID</th>
                        <th>Order ID</th>
                        <th>Mathod</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Payment Date</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['payment_id']) ?></td>
                            <td><?= htmlspecialchars($row['order_id']) ?></td>
                            <td><?= htmlspecialchars($row['payment_mathod']) ?></td>
                            <td>$<?= number_format($row['amount'], 2) ?></td>
                            <td><?= htmlspecialchars($row['payment_startus']) ?></td>
                            <td><?= htmlspecialchars($row['payment_date']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td><?= htmlspecialchars($row['updated_at']) ?></td>
                            <td>
                                <a href="?view=<?= $row['payment_id'] ?>" class="btn btn-sm btn-info">View</a>
                                <a href="?edit=<?= $row['payment_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="?delete=<?= $row['payment_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="9">No payments found.</td></tr>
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
