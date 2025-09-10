<?php
session_start();
require_once 'conn.php'; // Database connection

$error = '';

// Handle login
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn,"SELECT admin_id,password FROM admins WHERE username=?");
    mysqli_stmt_bind_param($stmt,"s",$username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if($row = mysqli_fetch_assoc($res)){
        if(password_verify($password, $row['password'])){
            $_SESSION['admin_id'] = $row['admin_id'];
            header("Location:admin_insert.php"); // Redirect to dashboard
            exit;
        } else {
            $error = "❌ Invalid password!";
        }
    } else {
        $error = "❌ Admin not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #1e1e2f;
    color: #fff;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.card {
    background: #2c2c3a;
    border-radius: 12px;
    padding: 30px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
}
.card h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #1219f3ff;
}
.form-control {
    background: #3a3a4b;
    border: none;
    color: #fff;
}
.form-control:focus {
    background: #3a3a4b;
    color: #fff;
    box-shadow: none;
    border: 1px solid  #1219f3ff;
}
.btn-login {
    background: #1219f3ff;
    border: none;
    width: 100%;
    padding: 10px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 8px;
    transition: 0.2s;
}
.btn-login:hover {
    background:  #1219f3ff;
}
.alert {
    font-size: 14px;
}
</style>
</head>
<body>

<div class="card">
    <div><a href="home_page.php">cancel</a></div>
    <h2>Admin Login</h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button type="submit" name="login" class="btn btn-login">Login</button>
    </form>
</div>

</body>
</html>
