<?php
require_once 'config.php';

// Helper Functions

function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function upload_file($file, $allowed_types = ['jpg', 'jpeg', 'png', 'gif']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error'];
    }

    $file_info = pathinfo($file['name']);
    $extension = strtolower($file_info['extension']);
    
    if (!in_array($extension, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File too large'];
    }

    $new_filename = uniqid() . '.' . $extension;
    $upload_path = UPLOAD_DIR . $new_filename;

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        return ['success' => true, 'filename' => $new_filename];
    } else {
        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
}

function get_publications($approved = '1', $type = null, $search = null, $limit = null) {
    global $conn;
    
    $sql = "SELECT p.*, u.name as submitted_by_name 
            FROM publications p 
            JOIN users u ON p.submitted_by = u.id 
            WHERE p.approved = ?";
    
    $params = [$approved];
    $types = "i";
    
    if ($type) {
        $sql .= " AND p.type = ?";
        $params[] = $type;
        $types .= "s";
    }
    
    if ($search) {
        $sql .= " AND (p.title LIKE ? OR p.description LIKE ?)";
        $search_term = "%" . $search . "%";
        $params[] = $search_term;
        $params[] = $search_term;
        $types .= "ss";
    }
    
    $sql .= " ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
        $types .= "i";
    }
    
    $stmt = $conn->prepare($sql);
    if ($types) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_featured_publication() {
    global $conn;
    
    $sql = "SELECT p.*, u.name as submitted_by_name 
            FROM publications p 
            JOIN users u ON p.submitted_by = u.id 
            WHERE p.approved = 1 
            ORDER BY p.created_at DESC 
            LIMIT 1";
    
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

function get_pending_submissions() {
    return get_publications('0');
}

function submit_publication($title, $description, $type, $link, $cover_image, $submitted_by) {
    global $conn;
    
    $sql = "INSERT INTO publications (title, description, type, link, cover_image, submitted_by, approved, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 1, NOW())";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([$title, $description, $type, $link, $cover_image, $submitted_by])) {
        return ['success' => true, 'publication_id' => $conn->insert_id];
    } else {
        return ['success' => false, 'message' => 'Failed to submit publication'];
    }
}

function delete_publication($publication_id) {
    global $conn;
    
    // First get the publication to check for cover image
    $sql = "SELECT cover_image FROM publications WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $publication_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $publication = $result->fetch_assoc();
    
    // Delete cover image file if exists
    if ($publication && $publication['cover_image']) {
        $cover_path = 'uploads/' . $publication['cover_image'];
        if (file_exists($cover_path)) {
            unlink($cover_path);
        }
    }
    
    // Delete publication from database
    $sql = "DELETE FROM publications WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $publication_id);
    return $stmt->execute();
}

function approve_publication($publication_id, $admin_id) {
    global $conn;
    
    $sql = "UPDATE publications SET approved = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$publication_id]);
}

function reject_publication($publication_id, $admin_id) {
    global $conn;
    
    $sql = "UPDATE publications SET approved = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$publication_id]);
}

function register_user($username, $email, $password, $name, $role = 'staff') {
    global $conn;
    
    // Check if user exists
    $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->execute([$username, $email]);
    
    if ($check_stmt->get_result()->num_rows > 0) {
        return ['success' => false, 'message' => 'Username or email already exists'];
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $sql = "INSERT INTO users (username, email, password, name, role) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([$username, $email, $hashed_password, $name, $role])) {
        return ['success' => true, 'user_id' => $conn->insert_id];
    } else {
        return ['success' => false, 'message' => 'Registration failed'];
    }
}

function login_user($username, $password) {
    global $conn;
    
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->get_result()->fetch_assoc();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        return ['success' => true];
    } else {
        return ['success' => false, 'message' => 'Invalid username or password'];
    }
}

function logout_user() {
    session_destroy();
    redirect('login.php');
}

?>
