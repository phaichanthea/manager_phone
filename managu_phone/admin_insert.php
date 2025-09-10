<?php
// ======================
// Database Connection
// ======================
require_once 'conn.php';

// =====================
// Variables
// =====================
$username = $password = $confirm = "";
$image = "";
$success = $error = "";
$edit_id = 0;
$view_admin = null;

// =====================
// Handle form submission
// =====================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Handle image upload
    $uploaded_image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $filename = basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
            $newname = uniqid() . "." . $ext;
            $target_file = $target_dir . $newname;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $uploaded_image = $newname;
            }
        }
    }

    // Update admin
    if (isset($_POST['update'])) {
        $edit_id = intval($_POST['id']);
        $username = trim($_POST['username']);

        if (empty($username)) {
            $error = "⚠️ Username is required!";
        } else {
            if ($uploaded_image) {
                $sql = "UPDATE admins SET username=?, image=?, updated_at=NOW() WHERE admin_id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ssi", $username, $uploaded_image, $edit_id);
            } else {
                $sql = "UPDATE admins SET username=?, updated_at=NOW() WHERE admin_id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "si", $username, $edit_id);
            }
            if (mysqli_stmt_execute($stmt)) {
                $success = "✅ Admin updated successfully!";
            } else {
                $error = "❌ Error: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
    }

    // Insert admin
    if (isset($_POST['insert'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $confirm  = trim($_POST['confirm']);

        if (empty($username) || empty($password) || empty($confirm)) {
            $error = "⚠️ All fields are required!";
        } elseif ($password !== $confirm) {
            $error = "❌ Passwords do not match!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO admins (username, password, image) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $username, $hashed, $uploaded_image);
            if (mysqli_stmt_execute($stmt)) {
                $success = "✅ Admin added successfully!";
                $username = $password = $confirm = "";
            } else {
                $error = "❌ Error: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// =====================
// Handle Delete
// =====================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM admins WHERE admin_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// =====================
// Handle Edit
// =====================
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $sql = "SELECT * FROM admins WHERE admin_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $username = $row['username'];
        $image = $row['image'];
    }
    mysqli_stmt_close($stmt);
}

// =====================
// Handle View
// =====================
if (isset($_GET['view'])) {
    $view_id = intval($_GET['view']);
    $sql = "SELECT admin_id, username, image, created_at, updated_at FROM admins WHERE admin_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $view_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $view_admin = $row;
    }
    mysqli_stmt_close($stmt);
}

// =====================
// Fetch all admins
// =====================
$result = mysqli_query($conn, "SELECT admin_id, username, image, created_at, updated_at FROM admins ORDER BY admin_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<style>
body { background-color: #333; color: #fff; }
.card { background-color: #444; color: #fff; }
.table-dark th { background-color: #555; }
img.admin-img { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; }
.cancel{ margin: 10px; }
</style>
</head>
<body>
<div class="container mt-5">

<div class="cancel"><a href="home_page.php" class="btn btn-secondary">Cancel</a></div>
<div class="d-flex justify-content-end p-3">
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<!-- View Admin -->
<?php if ($view_admin): ?>
<div class="card mb-4 shadow-lg text-center">
    <div class="card-body">
        <h2 class="mb-4">👤 View Admin</h2>
        <?php if ($view_admin['image']): ?>
            <img src="uploads/<?= $view_admin['image'] ?>" class="admin-img mb-3">
        <?php endif; ?>
        <p><strong>ID:</strong> <?= $view_admin['admin_id'] ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($view_admin['username']) ?></p>
        <p><strong>Created At:</strong> <?= $view_admin['created_at'] ?></p>
        <p><strong>Updated At:</strong> <?= $view_admin['updated_at'] ?></p>
        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<?php endif; ?>

<!-- Insert / Update Form -->
<div class="card mb-4 shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4"><?= $edit_id ? "Edit Admin" : "Add New Admin" ?></h2>
        <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $edit_id ?>">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($username) ?>" required>
            </div>
            <?php if (!$edit_id): ?>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" name="confirm" class="form-control" required>
            </div>
            <?php endif; ?>
            <div class="mb-3">
                <label>Profile Image</label>
                <input type="file" name="image" class="form-control">
                <?php if ($image): ?>
                    <img src="uploads/<?= $image ?>" class="admin-img mt-2">
                <?php endif; ?>
            </div>
            <button type="submit" name="<?= $edit_id ? 'update' : 'insert' ?>" class="btn btn-<?= $edit_id ? 'primary' : 'success' ?> w-100">
                <?= $edit_id ? "Update Admin" : "Add Admin" ?>
            </button>
            <?php if ($edit_id): ?>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary w-100 mt-2">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Admins Table -->
<div class="card shadow-lg">
    <div class="card-body">
        <h2 class="text-center mb-4">Admin List</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Username</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['admin_id'] ?></td>
                            <td>
                                <?php if ($row['image']): ?>
                                    <img src="uploads/<?= $row['image'] ?>" class="admin-img">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td><?= $row['updated_at'] ?></td>
                            <td>
                                <a href="?view=<?= $row['admin_id'] ?>" class="btn btn-sm btn-info"><i class="fa fa-eye"></i></a>
                                <a href="?edit=<?= $row['admin_id'] ?>" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                <a href="?delete=<?= $row['admin_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No admins found.</td></tr>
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
