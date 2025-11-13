<?php
require_once 'config.php';
require_once 'functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    redirect('login.php');
}

$success = '';
$error = '';

// Handle publication deletion
if (isset($_POST['delete'])) {
    $publication_id = $_POST['publication_id'];
    if (delete_publication($publication_id)) {
        $success = 'Publication deleted successfully!';
    } else {
        $error = 'Failed to delete publication.';
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve'])) {
        $publication_id = $_POST['publication_id'];
        if (approve_publication($publication_id, $_SESSION['user_id'])) {
            $success = 'Publication approved successfully!';
        } else {
            $error = 'Failed to approve publication.';
        }
    } elseif (isset($_POST['reject'])) {
        $publication_id = $_POST['publication_id'];
        if (reject_publication($publication_id, $_SESSION['user_id'])) {
            $success = 'Publication rejected.';
        } else {
            $error = 'Failed to reject publication.';
        }
    } elseif (isset($_POST['toggle_featured'])) {
        $publication_id = $_POST['publication_id'];
        $is_featured = $_POST['is_featured'] === '1' ? 0 : 1;
        
        $sql = "UPDATE publications SET featured = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute([$is_featured, $publication_id])) {
            $success = $is_featured ? 'Publication removed from featured.' : 'Publication marked as featured!';
        } else {
            $error = 'Failed to update featured status.';
        }
    }
}

// Get statistics
$total_publications = $conn->query("SELECT COUNT(*) as count FROM publications")->fetch_assoc()['count'];
$pending_count = $conn->query("SELECT COUNT(*) as count FROM publications WHERE approved = 0")->fetch_assoc()['count'];
$approved_count = $conn->query("SELECT COUNT(*) as count FROM publications WHERE approved = 1")->fetch_assoc()['count'];
$rejected_count = $conn->query("SELECT COUNT(*) as count FROM publications WHERE approved = 2")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

// Get pending submissions
$pending_submissions = get_pending_submissions();

// Get all publications for management
$sql = "SELECT p.*, u.name as submitted_by_name 
        FROM publications p 
        JOIN users u ON p.submitted_by = u.id 
        ORDER BY p.created_at DESC 
        LIMIT 50";
$result = $conn->query($sql);
$all_publications = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $all_publications[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - The FISHERMAN</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    
    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        
        .side-drawer {
            width: 280px;
            background: var(--primary-navy-gradient);
            color: var(--metallic-silver-light);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: var(--shadow-xl);
            border-right: 1px solid rgba(136, 146, 176, 0.2);
        }
        
        .main-content {
            margin-left: 280px;
            flex: 1;
            background: var(--white);
            min-height: 100vh;
        }
        
        .drawer-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(136, 146, 176, 0.2);
        }
        
        .drawer-logo {
            height: 50px;
            margin-bottom: 15px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }
        
        .drawer-nav {
            padding: 20px 0;
        }
        
        .drawer-nav-item {
            display: block;
            padding: 15px 20px;
            color: var(--metallic-silver);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
        }
        
        .drawer-nav-item:hover {
            background: rgba(255, 140, 66, 0.1);
            color: var(--orange-accent);
            border-left-color: var(--orange-accent);
            text-decoration: none;
        }
        
        .drawer-nav-item.active {
            background: rgba(255, 140, 66, 0.15);
            color: var(--orange-accent);
            border-left-color: var(--orange-accent);
        }
        
        .drawer-nav-item i {
            width: 20px;
            margin-right: 10px;
        }
        
        .content-header {
            background: var(--light-gray);
            padding: 30px;
            border-bottom: 1px solid var(--silver-gray);
        }
        
        .content-body {
            padding: 30px;
        }
        
        @media (max-width: 768px) {
            .side-drawer {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Side Drawer -->
        <div class="side-drawer">
            <div class="drawer-header">
                <img src="logo.jpg" alt="The FISHERMAN Logo" class="drawer-logo">
                <h4 style="color: var(--metallic-silver-light); font-family: 'Montserrat', sans-serif; font-weight: 700;">Admin Panel</h4>
                <small style="color: var(--metallic-silver);"><?php echo htmlspecialchars($_SESSION['name']); ?></small>
            </div>
            
            <div class="drawer-nav">
                <a href="#overview" class="drawer-nav-item active" onclick="showSection('overview')">
                    <i class="fas fa-chart-line"></i> Overview
                </a>
                <a href="#upload" class="drawer-nav-item" onclick="showSection('upload')">
                    <i class="fas fa-upload"></i> Upload Work
                </a>
                <a href="#manage" class="drawer-nav-item" onclick="showSection('manage')">
                    <i class="fas fa-briefcase"></i> Manage Work
                </a>
                <a href="index.php" class="drawer-nav-item">
                    <i class="fas fa-home"></i> View Home
                </a>
                <a href="logout.php" class="drawer-nav-item" style="color: #ef4444;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

                <!-- Main Content Area -->
        <div class="main-content">
            <!-- Success/Error Messages -->
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Overview Section -->
            <div id="overview-section" class="content-section">
                <div class="content-header">
                    <h2 style="color: var(--text-dark); font-family: 'Montserrat', sans-serif; font-weight: 700;">
                        <i class="fas fa-chart-line"></i> Admin Overview
                    </h2>
                    <p class="mb-0" style="color: var(--text-light);">System statistics and summary</p>
                </div>
                
                <div class="content-body">
                    <div class="row">
                        <div class="col-md-2-4 mb-3">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $total_publications; ?></div>
                                <div class="stat-label">Total Publications</div>
                            </div>
                        </div>
                        <div class="col-md-2-4 mb-3">
                            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                <div class="stat-number"><?php echo $pending_count; ?></div>
                                <div class="stat-label">Pending Review</div>
                            </div>
                        </div>
                        <div class="col-md-2-4 mb-3">
                            <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                                <div class="stat-number"><?php echo $approved_count; ?></div>
                                <div class="stat-label">Approved</div>
                            </div>
                        </div>
                        <div class="col-md-2-4 mb-3">
                            <div class="stat-card" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                                <div class="stat-number"><?php echo $rejected_count; ?></div>
                                <div class="stat-label">Rejected</div>
                            </div>
                        </div>
                        <div class="col-md-2-4 mb-3">
                            <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                                <div class="stat-number"><?php echo $total_users; ?></div>
                                <div class="stat-label">Total Users</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Work Section -->
            <div id="upload-section" class="content-section" style="display: none;">
                <div class="content-header">
                    <h2 style="color: var(--text-dark); font-family: 'Montserrat', sans-serif; font-weight: 700;">
                        <i class="fas fa-upload"></i> Upload Work
                    </h2>
                    <p class="mb-0" style="color: var(--text-light);">Submit a new publication</p>
                </div>
                
                <div class="content-body">
                    <div class="dashboard-card">
                        <form method="POST" action="submit_publication.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title *</label>
                                        <input type="text" class="form-control" name="title" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Type *</label>
                                        <select class="form-select" name="type" required>
                                            <option value="">Select Type</option>
                                            <option value="magazine">Magazine</option>
                                            <option value="tabloid">Tabloid</option>
                                            <option value="newsletter">Newsletter</option>
                                            <option value="literary_piece">Literary Piece</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Description *</label>
                                <textarea class="form-control" name="description" rows="4" required></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Cover Image</label>
                                        <input type="file" class="form-control" name="cover_image" accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Publication Link *</label>
                                        <input type="url" class="form-control" name="publication_link" required 
                                               placeholder="https://drive.google.com/...">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary-custom">
                                    <i class="fas fa-upload"></i> Upload Publication
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Manage Work Section -->
            <div id="manage-section" class="content-section" style="display: none;">
                <div class="content-header">
                    <h2 style="color: var(--text-dark); font-family: 'Montserrat', sans-serif; font-weight: 700;">
                        <i class="fas fa-briefcase"></i> Manage Work
                    </h2>
                    <p class="mb-0" style="color: var(--text-light);">View and remove uploaded works</p>
                </div>
                
                <div class="content-body">
                    <?php if (!empty($all_publications)): ?>
                        <div class="row">
                            <?php foreach ($all_publications as $publication): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 shadow-sm" style="border: none; border-radius: 12px; overflow: hidden;">
                                    <?php if ($publication['cover_image']): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($publication['cover_image']); ?>" 
                                             alt="<?php echo htmlspecialchars($publication['title']); ?>" 
                                             style="width: 100%; height: 200px; object-fit: cover;">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 200px; background: var(--light-gray); 
                                             display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-newspaper fa-3x" style="color: var(--text-light);"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="card-title mb-0" style="color: var(--text-dark); font-weight: 600;">
                                                <?php echo htmlspecialchars($publication['title']); ?>
                                            </h5>
                                            <span class="badge" style="background: var(--orange-gradient); color: white;">
                                                <?php echo ucfirst(htmlspecialchars($publication['type'])); ?>
                                            </span>
                                        </div>
                                        
                                        <p class="card-text text-muted mb-3" style="font-size: 0.9rem;">
                                            <?php echo htmlspecialchars(substr($publication['description'], 0, 80)) . '...'; ?>
                                        </p>
                                        
                                        <div class="mb-3">
                                            <small class="text-muted d-block">
                                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($publication['submitted_by_name']); ?>
                                            </small>
                                            <small class="text-muted d-block">
                                                <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($publication['submitted_at'])); ?>
                                            </small>
                                        </div>
                                        
                                        <div class="d-flex gap-2">
                                            <a href="<?php echo htmlspecialchars($publication['link'] ?? '#'); ?>" 
                                               target="_blank" class="btn btn-sm flex-fill" 
                                               style="background: var(--primary-navy); color: white; border: none;">
                                                <i class="fas fa-external-link-alt"></i> View
                                            </a>
                                            <form method="POST" style="display: inline-block;" 
                                                  onsubmit="return confirm('Are you sure you want to delete this work?');">
                                                <input type="hidden" name="publication_id" value="<?php echo $publication['id']; ?>">
                                                <button type="submit" name="delete" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-briefcase fa-4x" style="color: var(--text-light);"></i>
                            <h4 class="mt-3" style="color: var(--text-dark);">No Works Found</h4>
                            <p style="color: var(--text-light);">No works have been uploaded yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

                    </div>
    </div>

    <script>
        function showSection(section) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(sec => {
                sec.style.display = 'none';
            });
            
            // Remove active class from all nav items
            document.querySelectorAll('.drawer-nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(section + '-section').style.display = 'block';
            
            // Add active class to clicked nav item
            event.target.classList.add('active');
        }
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-custom mt-auto">
        <div class="container">
            <div class="text-center py-3">
                <p class="mb-0">&copy; 2024 The FISHERMAN. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        .col-md-2-4 {
            flex: 0 0 auto;
            width: 20%;
        }
        
        @media (max-width: 768px) {
            .col-md-2-4 {
                width: 50%;
            }
        }
        
        @media (max-width: 576px) {
            .col-md-2-4 {
                width: 100%;
            }
        }
    </style>
</body>
</html>
