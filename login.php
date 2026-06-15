<?php
$page_title = 'Login';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];

        $_SESSION['success'] = "Welcome back, " . $user['fullname'] . "!";
        
        // Redirect based on role
        if ($user['role'] === 'admin') {
            redirect('admin-dashboard.php');
        } elseif ($user['role'] === 'seller') {
            redirect('seller-dashboard.php');
        } else {
            redirect('customer-dashboard.php');
        }
    } else {
        $_SESSION['error'] = "Invalid email or password!";
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <h2>Login</h2>
    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
    </form>
    <p style="margin-top: 20px; text-align: center;">Don't have an account? <a href="register.php" style="color: var(--secondary-color);">Register here</a></p>
</div>

<?php include 'includes/footer.php'; ?>
