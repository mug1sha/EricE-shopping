<?php
$page_title = 'Manage Users';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_admin();

// Handle User Deletion
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    
    // Prevent admin from deleting themselves
    if ($delete_id === $_SESSION['user_id']) {
        $_SESSION['error'] = "You cannot delete your own admin account!";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$delete_id])) {
            $_SESSION['success'] = "User deleted successfully!";
        } else {
            $_SESSION['error'] = "Failed to delete user.";
        }
    }
    redirect('manage-users.php');
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

include 'includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1>Manage Users</h1>
    <span style="background: var(--secondary-color); color: #fff; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
        Total Users: <?php echo count($users); ?>
    </span>
</div>

<div style="background: var(--white); border-radius: 8px; box-shadow: var(--shadow); overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left; border-bottom: 1px solid var(--border-color);">
                <th style="padding: 15px;">Profile</th>
                <th style="padding: 15px;">Full Name</th>
                <th style="padding: 15px;">Email</th>
                <th style="padding: 15px;">Phone</th>
                <th style="padding: 15px;">Role</th>
                <th style="padding: 15px;">Joined Date</th>
                <th style="padding: 15px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px;">
                        <img src="assets/images/<?php echo $user['profile_image'] ?? 'default-profile.png'; ?>" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; border: 2px solid var(--border-color);">
                    </td>
                    <td style="padding: 15px; font-weight: 600;"><?php echo $user['fullname']; ?></td>
                    <td style="padding: 15px;"><?php echo $user['email']; ?></td>
                    <td style="padding: 15px;"><?php echo $user['phone'] ?: 'N/A'; ?></td>
                    <td style="padding: 15px;">
                        <span style="padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; text-transform: capitalize; background: <?php 
                            echo $user['role'] === 'admin' ? '#f8d7da; color: #721c24;' : 
                                ($user['role'] === 'seller' ? '#cce5ff; color: #004085;' : '#d4edda; color: #155724;');
                        ?>">
                            <?php echo $user['role']; ?>
                        </span>
                    </td>
                    <td style="padding: 15px; font-size: 0.9rem;"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td style="padding: 15px; text-align: center;">
                        <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                            <a href="manage-users.php?delete_id=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm btn-delete" title="Delete User">
                                <i class="fas fa-user-times"></i>
                            </a>
                        <?php else: ?>
                            <span style="font-size: 0.8rem; color: var(--light-text);">Current User</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
