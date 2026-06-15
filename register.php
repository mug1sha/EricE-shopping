<?php
$page_title = 'Register';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = sanitize($_POST['fullname']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = sanitize($_POST['role']);

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match!";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = "Email already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Handle profile image upload
            $profile_image = 'default-profile.png';
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                $uploaded = upload_image($_FILES['profile_image'], 'assets/images/');
                if ($uploaded) {
                    $profile_image = $uploaded;
                }
            }

            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password, role, profile_image) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$fullname, $email, $phone, $hashed_password, $role, $profile_image])) {
                $_SESSION['success'] = "Registration successful! You can now login.";
                redirect('login.php');
            } else {
                $_SESSION['error'] = "Registration failed. Please try again.";
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <h2>Create Account</h2>
    <form action="register.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="fullname">Full Name</label>
            <input type="text" name="fullname" id="fullname" required>
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" name="phone" id="phone">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" required>
        </div>
        <div class="form-group">
            <label for="role">Register As</label>
            <select name="role" id="role" required>
                <option value="customer">Customer</option>
                <option value="seller">Seller</option>
            </select>
        </div>
        <div class="form-group">
            <label for="profile_image">Profile Image (Optional)</label>
            <input type="file" name="profile_image" id="profile_image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
    </form>
    <p style="margin-top: 20px; text-align: center;">Already have an account? <a href="login.php" style="color: var(--secondary-color);">Login here</a></p>
</div>

<?php include 'includes/footer.php'; ?>
