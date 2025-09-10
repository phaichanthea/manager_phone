<?php
require_once 'conn.php'; // Database connection

// =====================
// Export to Excel
// =====================
if (isset($_GET['export'])) {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=customers.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $export_result = mysqli_query($conn, "SELECT * FROM customers ORDER BY customer_id DESC");
    echo "Customer ID\tName\tEmail\tPhone\tAddress\tCreated At\tUpdated At\n";
    while ($row = mysqli_fetch_assoc($export_result)) {
        echo $row['customer_id'] . "\t" .
             $row['name'] . "\t" .
             $row['email'] . "\t" .
             $row['phone'] . "\t" .
             $row['address'] . "\t" .
             $row['created_at'] . "\t" .
             $row['updated_at'] . "\n";
    }
    exit;
}

// =====================
// Variables
// =====================
$name = $email = $password = $confirm = $phone = $address = "";
$success = $error = "";
$edit_id = 0;
$view_customer = null;

// =====================
// Handle form submission
// =====================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Update
    if (isset($_POST['update'])) {
        $edit_id = intval($_POST['id']);
        $sql = "UPDATE customers SET name=?, email=?, phone=?, address=?, updated_at=NOW()";
        $params = [$name, $email, $phone, $address];

        if (!empty($_POST['password'])) {
            $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql .= ", password=?";
            $params[] = $hashed;
        }
        $sql .= " WHERE customer_id=?";
        $params[] = $edit_id;

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)-1).'i', ...$params);
        if (mysqli_stmt_execute($stmt)) $success = "✅ Customer updated successfully!";
        else $error = "❌ Error: ".mysqli_error($conn);
        mysqli_stmt_close($stmt);
    }

    // Insert
    if (isset($_POST['insert'])) {
        $confirm = trim($_POST['confirm']);
        if (empty($name) || empty($email) || empty($_POST['password']) || empty($confirm) || empty($phone) || empty($address)) {
            $error = "⚠️ All fields are required!";
        } elseif ($_POST['password'] !== $confirm) {
            $error = "❌ Passwords do not match!";
        } else {
            $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO customers (name,email,password,phone,address) VALUES (?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $hashed, $phone, $address);
            if (mysqli_stmt_execute($stmt)) $success = "✅ Customer added successfully!";
            else $error = "❌ Error: ".mysqli_error($conn);
            mysqli_stmt_close($stmt);
            $name = $email = $password = $confirm = $phone = $address = "";
        }
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM customers WHERE customer_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Edit
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM customers WHERE customer_id=?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $name = $row['name'];
        $email = $row['email'];
        $phone = $row['phone'];
        $address = $row['address'];
    }
    mysqli_stmt_close($stmt);
}

// View
if (isset($_GET['view'])) {
    $view_id = intval($_GET['view']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM customers WHERE customer_id=?");
    mysqli_stmt_bind_param($stmt, "i", $view_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) $view_customer = $row;
    mysqli_stmt_close($stmt);
}

// Fetch all customers
$result = mysqli_query($conn, "SELECT * FROM customers ORDER BY customer_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { 
    background: linear-gradient(135deg, #0d6efd, #0a58ca); 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    min-height: 100vh; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    padding: 20px;
}

.card { 
    margin: 0 auto;
    background: #fff; 
    border-radius: 20px; 
    padding: 2rem; 
    width: 100%; 
    max-width: 500px; 
    box-shadow: 0 10px 25px rgba(0,0,0,0.3); 
    transition: 0.3s; 
}

.card:hover { 
    transform: translateY(-5px); 
    box-shadow: 0 15px 30px rgba(13, 110, 253, 0.4); 
}

h2 { 
    color: #0d6efd; 
    margin-bottom: 1.5rem; 
    text-align: center;
}

.form-control { 
    border-radius: 50px; 
    padding: 10px 20px; 
    margin-bottom: 15px; 
    border: 1px solid #0d6efd; 
}

.btn-success, .btn-primary, .btn-login { 
    background: #0d6efd; 
    color: #fff; 
    border: none; 
    border-radius: 50px; 
    padding: 10px 20px; 
    width: 100%; 
    transition: 0.3s; 
}

.btn-success:hover, .btn-primary:hover, .btn-login:hover { 
    background: #0a58ca; 
    transform: scale(1.05); 
}

a { 
    color: #0d6efd; 
    text-decoration: none; 
}

a:hover { 
    text-decoration: underline; 
}

.alert { 
    border-radius: 50px; 
    padding: 10px 15px; 
}

.btn-danger { 
    background: #0d6efd; 
    color: #fff; 
    border-radius: 50px; 
    transition: 0.3s; 
}

.btn-danger:hover { 
    background: #0a58ca; 
}


</style>
</head>
<body>
<div class="container mt-5">
  <div class="d-flex justify-content-end p-3">
    <a href="shop_now.php" class="btn btn-danger">Shop Now</a>
  </div>
<!-- View Customer -->
<?php if ($view_customer): ?>
<div class="card mb-4 shadow-lg text-center">
    <div class="card-body">
        <h2 class="mb-4">Register</h2>
        <p><strong>ID:</strong> <?= $view_customer['customer_id'] ?></p>
        <p><strong>Name:</strong> <?= htmlspecialchars($view_customer['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($view_customer['email']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($view_customer['phone']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($view_customer['address']) ?></p>
        <p><strong>Created At:</strong> <?= $view_customer['created_at'] ?></p>
        <p><strong>Updated At:</strong> <?= $view_customer['updated_at'] ?></p>
        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<?php endif; ?>

<!-- Add / Edit Form -->
<div class="card mb-4 shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4"><?= $edit_id ? "Edit Customer" : "Add New Customer" ?></h2>
        <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit_id ?>">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="mb-3">
                <label>Password <?= $edit_id ? "(Leave blank to keep current)" : "" ?></label>
                <input type="password" name="password" class="form-control" <?= $edit_id ? "" : "required" ?>>
            </div>
            <?php if (!$edit_id): ?>
            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" name="confirm" class="form-control" required>
            </div>
            <?php endif; ?>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>" required>
            </div>
            <div class="mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control" required><?= htmlspecialchars($address) ?></textarea>
            </div>
            <button type="submit" name="<?= $edit_id ? 'update' : 'insert' ?>" class="btn btn-<?= $edit_id ? 'primary' : 'success' ?> w-100">
                <?= $edit_id ? "Update Customer" : "Add Customer" ?>
            </button>
            <?php if ($edit_id): ?>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary w-100 mt-2">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>
<!-- Export Button -->
    </div>
</div>

</div>
</body>
</html>

<?php mysqli_close($conn); ?>
