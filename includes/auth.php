<?php
/**
 * Role-Based Access Control
 */

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function require_role($role) {
    require_login();
    if ($_SESSION['role'] !== $role) {
        // Redirect unauthorized users to their respective dashboards or home
        if ($_SESSION['role'] === 'admin') {
            header("Location: admin-dashboard.php");
        } elseif ($_SESSION['role'] === 'seller') {
            header("Location: seller-dashboard.php");
        } else {
            header("Location: customer-dashboard.php");
        }
        exit();
    }
}

function require_admin() {
    require_role('admin');
}

function require_seller() {
    require_role('seller');
}

function require_customer() {
    require_role('customer');
}
?>
