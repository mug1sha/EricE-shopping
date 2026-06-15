<?php
/**
 * Utility Functions
 */

/**
 * Sanitize input data
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Redirect to a specific URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Check if a user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user role
 */
function get_user_role() {
    return $_SESSION['role'] ?? null;
}

/**
 * Format price
 */
function format_price($price) {
    return '$' . number_format($price, 2);
}

/**
 * Handle image upload
 */
function upload_image($file, $target_dir) {
    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $imageFileType;
    $target_path = $target_dir . $new_filename;

    // Check if image file is a actual image or fake image
    $check = getimagesize($file["tmp_name"]);
    if($check === false) return false;

    // Check file size (limit to 5MB)
    if ($file["size"] > 5000000) return false;

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) return false;

    if (move_uploaded_file($file["tmp_name"], $target_path)) {
        return $new_filename;
    } else {
        return false;
    }
}

/**
 * Handle document upload
 */
function upload_document($file, $target_dir) {
    $target_file = $target_dir . basename($file["name"]);
    $docFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $docFileType;
    $target_path = $target_dir . $new_filename;

    // Check file size (limit to 10MB)
    if ($file["size"] > 10000000) return false;

    // Allow certain file formats
    $allowed = ['pdf', 'doc', 'docx', 'txt'];
    if(!in_array($docFileType, $allowed)) return false;

    if (move_uploaded_file($file["tmp_name"], $target_path)) {
        return $new_filename;
    } else {
        return false;
    }
}
?>
