<?php
session_start();
require_once 'conn.php';

// // Redirect if already logged in
// if (isset($_SESSION['customer_id'])) {
//     header("Location: product.php");
//     exit;
// }

$email = $password = "";
$error = "";

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "⚠️ Please enter both email and password!";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT customer_id, name, password FROM customers WHERE email=?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['customer_id'] = $row['customer_id'];
                $_SESSION['customer_name'] = $row['name'];
                header("Location: fronend_product.php"); // redirect to products page
                exit;
            } else {
                $error = "❌ Incorrect password!";
            }
        } else {
            $error = "❌ Email not registered!";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Login - PhoneShop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { 
    background: linear-gradient(135deg, #0d6efd, #0a58ca); 
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    height:100vh; 
    display:flex; 
    align-items:center; 
    justify-content:center; 
}

.card { 
    color: #fff;
    background:#fff; 
    border-radius:20px; 
    padding:2rem; 
    width:100%; 
    max-width:400px; 
    box-shadow:0 10px 25px rgba(0,0,0,0.3); 
    text-align:center; 
}

h2 { 
    color:#0d6efd; 
    margin-bottom:1.5rem; 
}

.form-control { 
    border-radius:50px; 
    padding:10px 20px; 
    margin-bottom:15px; 
}

.btn-login { 
    background:#0d6efd; 
    color:#fff; 
    border:none; 
    border-radius:50px; 
    padding:10px 20px; 
    width:100%; 
    transition:0.3s; 
}

.btn-login:hover { 
    background:#0a58ca; 
    transform:scale(1.05); 
}

a { 
    color:#0d6efd; 
    text-decoration:none; 
}

a:hover { 
    text-decoration:underline; 
}

.alert { 
    border-radius:50px; 
    padding:10px 15px; 
}

</style>
</head>
<body>

<div class="card">
    <h2> Login</h2>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST">
        <input type="email" name="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($email) ?>" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" class="btn btn-login">Login & Shop Now</button>
    </form>
    <p class="mt-3">Don't have an account? <a href="register_customer.php">Register Here</a></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php mysqli_close($conn); ?>
