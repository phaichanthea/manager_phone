<?php
require_once 'conn.php'; // Database connection

// =====================
// Variables
// =====================
$name_category = $description = "";
$success = $error = "";
$edit_id = 0;
$view_category = null;

// =====================
// Handle form submission
// =====================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name_category = trim($_POST['name_category']);
    $description = trim($_POST['description']);

    if (empty($name_category) || empty($description)) {
        $error = "⚠️ All fields are required!";
    } else {
        // Update
        if (isset($_POST['update'])) {
            $edit_id = intval($_POST['id']);
            $stmt = mysqli_prepare($conn, "UPDATE categories SET name_category=?, description=?, updated_at=NOW() WHERE category_id=?");
            mysqli_stmt_bind_param($stmt, "ssi", $name_category, $description, $edit_id);
            if (mysqli_stmt_execute($stmt)) $success = "✅ Category updated successfully!";
            else $error = "❌ Error: " . mysqli_error($conn);
            mysqli_stmt_close($stmt);
        }

        // Insert
        if (isset($_POST['insert'])) {
            $stmt = mysqli_prepare($conn, "INSERT INTO categories (name_category, description) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $name_category, $description);
            if (mysqli_stmt_execute($stmt)) $success = "✅ Category added successfully!";
            else $error = "❌ Error: " . mysqli_error($conn);
            mysqli_stmt_close($stmt);
            $name_category = $description = "";
        }
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE category_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Edit
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM categories WHERE category_id=?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $name_category = $row['name_category'];
        $description = $row['description'];
    }
    mysqli_stmt_close($stmt);
}

// View
if (isset($_GET['view'])) {
    $view_id = intval($_GET['view']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM categories WHERE category_id=?");
    mysqli_stmt_bind_param($stmt, "i", $view_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) $view_category = $row;
    mysqli_stmt_close($stmt);
}

// Fetch all categories
$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">

<title>Category Management</title>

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
<!-- View Category -->
<?php if ($view_category): ?>
<div class="card mb-4 shadow-lg text-center">
    <div class="card-body">
        <h2 class="mb-4">📁 View Category</h2>
        <p><strong>ID:</strong> <?= $view_category['category_id'] ?></p>
        <p><strong>Name:</strong> <?= htmlspecialchars($view_category['name_category']) ?></p>
        <p><strong>Description:</strong> <?= htmlspecialchars($view_category['description']) ?></p>
        <p><strong>Created At:</strong> <?= $view_category['created_at'] ?></p>
        <p><strong>Updated At:</strong> <?= $view_category['updated_at'] ?></p>
        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<?php endif; ?>

<!-- Add / Edit Form -->
<div class="card mb-4 shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4"><?= $edit_id ? "Edit Category" : "Add New Category" ?></h2>
        <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit_id ?>">
            <div class="mb-3">
                <label>Name Category</label>
                <input type="text" name="name_category" class="form-control" value="<?= htmlspecialchars($name_category) ?>" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" required><?= htmlspecialchars($description) ?></textarea>
            </div>
            <button type="submit" name="<?= $edit_id ? 'update' : 'insert' ?>" class="btn btn-<?= $edit_id ? 'primary' : 'success' ?> w-100">
                <?= $edit_id ? "Update Category" : "Add Category" ?>
            </button>
            <?php if ($edit_id): ?>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary w-100 mt-2">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Category Table -->
<div class="card shadow-lg">
    <div class="card-body">
      
        <h2 class="text-center mb-4">Category List</h2>
          <div class="mb-3 text-center">
            <a href="admin_insert.php" class="btn btn-primary">Add New Admin</a>
            <a href="product.php" class="btn btn-primary">Manage Products</a>
            <a href="orders.php" class="btn btn-primary">Manage Orders</a>
            <a href="customers.php" class="btn btn-primary">Manage Customers</a>
            <a href="payments.php" class="btn btn-primary">Manage Payments </a>
            <a href="order_item.php" class="btn btn-primary">Manage Order Items</a>

        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['category_id'] ?></td>
                            <td><?= htmlspecialchars($row['name_category']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td><?= $row['updated_at'] ?></td>
                            <td>
                                <a href="?view=<?= $row['category_id'] ?>" class="btn btn-sm btn-info">View</a>
                                <a href="?edit=<?= $row['category_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="?delete=<?= $row['category_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No categories found.</td></tr>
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
