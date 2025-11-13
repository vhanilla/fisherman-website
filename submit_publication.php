<?php
require_once 'config.php';
require_once 'functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    redirect('login.php');
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $type = $_POST['type'];
    $publication_link = trim($_POST['publication_link']);
    
    // Handle file upload
    $cover_image = '';
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['cover_image']['name']);
        $target_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $target_path)) {
            $cover_image = $file_name;
        }
    }
    
    // Submit publication (auto-approved)
    $result = submit_publication($title, $description, $type, $publication_link, $cover_image, $_SESSION['user_id']);
    
    if ($result['success']) {
        $success = 'Publication uploaded and published successfully!';
    } else {
        $error = $result['message'] ?? 'Failed to upload publication.';
    }
    
    // Redirect to home page after successful upload
    if ($success) {
        redirect('index.php');
    }
}

// If not POST request, redirect to admin panel
redirect('admin.php');
?>
