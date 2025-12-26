<?php
include 'includes/db.php';
include 'includes/auth.php';

// If user is already logged in, redirect to dashboard
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin_dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit();
}

$error = '';
$success = '';

// Check if user just registered
if (isset($_GET['registered'])) {
    $success = 'Registration successful! Please wait for admin approval before you can login.';
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, username, password, name, email, role, status FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if ($user['status'] === 'suspended') {
            $error = 'Your account has been suspended. Please contact administrator.';
        } elseif (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            // Get registration fee payment status for sellers
            if ($user['role'] === 'seller') {
                $fee_stmt = $conn->prepare("SELECT registration_fee_paid FROM users WHERE id = ?");
                $fee_stmt->bind_param("i", $user['id']);
                $fee_stmt->execute();
                $fee_result = $fee_stmt->get_result();
                $fee_user = $fee_result->fetch_assoc();
                $_SESSION['registration_fee_paid'] = $fee_user['registration_fee_paid'] ?? 'no';
            }
            
            // Redirect to dashboard after successful login
            if ($user['role'] === 'admin') {
                header('Location: admin_dashboard.php');
            } else {
                header('Location: dashboard.php');
            }
            exit();
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LAKI VEH</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-card">
            <h2>Login to LAKI VEH</h2>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <form method="post" class="auth-form">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary">Login</button>
            </form>
            <p class="auth-link">Don't have an account? <a href="register.php">Register here</a></p>
            <p class="auth-link"><small>Default Admin: username: admin, password: admin123</small></p>
        </div>
    </div>
</body>
</html>

