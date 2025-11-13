<?php
require_once 'config.php';
require_once 'functions.php';

// Get filter parameters
$type = isset($_GET['type']) ? clean_input($_GET['type']) : null;
$search = isset($_GET['search']) ? clean_input($_GET['search']) : null;

// Get publications
$publications = get_publications('1', $type, $search, 20);

// Get featured publication
$featured = get_featured_publication();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publications - The FISHERMAN</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="logo.jpg" alt="The FISHERMAN Logo" height="30">
                The FISHERMAN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" href="publications.php">Publications</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="about.php">About</a>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo $_SESSION['name']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item" href="admin.php">Admin Panel</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="container py-5">
        <div class="text-center">
            <h1 class="display-4 fw-bold" style="color: var(--primary-blue);">
                <i class="fas fa-newspaper"></i> Our Publications
            </h1>
            <p class="lead text-muted">Explore magazines, tabloids, newsletters, and literary pieces</p>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="container mb-5">
        <div class="search-container">
            <form method="GET" action="">
                <div class="row">
                    <div class="col-md-8">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" name="search" 
                                   placeholder="Search publications by title or keyword..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                            <button class="btn btn-primary-custom" type="submit">
                                Search
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select form-select-lg" name="type" onchange="this.form.submit()">
                            <option value="">All Types</option>
                            <option value="magazine" <?php echo $type === 'magazine' ? 'selected' : ''; ?>>
                                Magazines
                            </option>
                            <option value="tabloid" <?php echo $type === 'tabloid' ? 'selected' : ''; ?>>
                                Tabloids
                            </option>
                            <option value="newsletter" <?php echo $type === 'newsletter' ? 'selected' : ''; ?>>
                                Newsletters
                            </option>
                            <option value="literary_piece" <?php echo $type === 'literary_piece' ? 'selected' : ''; ?>>
                                Literary Pieces
                            </option>
                        </select>
                    </div>
                </div>
            </form>

            <!-- Quick Filter Buttons -->
            <div class="text-center mt-4">
                <a href="publications.php" class="filter-btn <?php echo !$type ? 'active' : ''; ?>">
                    <i class="fas fa-th"></i> All
                </a>
                <a href="publications.php?type=magazine" class="filter-btn <?php echo $type === 'magazine' ? 'active' : ''; ?>">
                    <i class="fas fa-book"></i> Magazines
                </a>
                <a href="publications.php?type=tabloid" class="filter-btn <?php echo $type === 'tabloid' ? 'active' : ''; ?>">
                    <i class="fas fa-newspaper"></i> Tabloids
                </a>
                <a href="publications.php?type=newsletter" class="filter-btn <?php echo $type === 'newsletter' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Newsletters
                </a>
                <a href="publications.php?type=literary_piece" class="filter-btn <?php echo $type === 'literary_piece' ? 'active' : ''; ?>">
                    <i class="fas fa-feather"></i> Literary
                </a>
            </div>
        </div>
    </div>

    <!-- Featured Publication -->
    <?php if ($featured && !$type && !$search): ?>
    <div class="container mb-5">
        <div class="featured-publication">
            <span class="featured-badge"><i class="fas fa-star"></i> Featured Publication</span>
            <div class="row align-items-center">
                <div class="col-md-4">
                    <?php if ($featured['cover_image']): ?>
                        <img src="uploads/<?php echo htmlspecialchars($featured['cover_image']); ?>" 
                             alt="<?php echo htmlspecialchars($featured['title']); ?>" 
                             class="img-fluid rounded shadow">
                    <?php else: ?>
                        <div class="publication-cover d-flex align-items-center justify-content-center rounded">
                            <i class="fas fa-book fa-4x text-white"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-8">
                    <h2 class="publication-title"><?php echo htmlspecialchars($featured['title']); ?></h2>
                    <p class="publication-description mb-4">
                        <?php echo htmlspecialchars($featured['description']); ?>
                    </p>
                    <div class="mb-3">
                        <span class="publication-type-badge">
                            <?php echo ucfirst(htmlspecialchars($featured['type'])); ?>
                        </span>
                        <small class="text-muted ms-3">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($featured['submitted_by_name']); ?>
                        </small>
                    </div>
                    <a href="<?php echo htmlspecialchars($featured['link'] ?? '#'); ?>" 
                       target="_blank" class="btn btn-primary-custom">
                        <i class="fas fa-external-link-alt"></i> Read Now
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Publications Grid -->
    <div class="container">
        <?php if (!empty($publications)): ?>
            <div class="row">
                <?php foreach ($publications as $publication): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="publication-card">
                        <div class="position-relative">
                            <?php if ($publication['cover_image']): ?>
                                <img src="uploads/<?php echo htmlspecialchars($publication['cover_image']); ?>" 
                                     alt="<?php echo htmlspecialchars($publication['title']); ?>" 
                                     class="publication-cover">
                            <?php else: ?>
                                <div class="publication-cover d-flex align-items-center justify-content-center">
                                    <i class="fas fa-book fa-4x text-white"></i>
                                </div>
                            <?php endif; ?>
                            <span class="publication-type-badge">
                                <?php echo ucfirst(htmlspecialchars($publication['type'])); ?>
                            </span>
                            <?php if ($publication['featured']): ?>
                                <span class="badge bg-warning" style="position: absolute; top: 10px; left: 10px;">
                                    <i class="fas fa-star"></i> Featured
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="p-4">
                            <h3 class="publication-title"><?php echo htmlspecialchars($publication['title']); ?></h3>
                            <p class="publication-description mb-4">
                                <?php echo htmlspecialchars(substr($publication['description'], 0, 150)) . '...'; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($publication['submitted_by_name']); ?>
                                </small>
                                <a href="<?php echo htmlspecialchars($publication['link'] ?? '#'); ?>" 
                                   target="_blank" 
                                   class="btn-read-now">
                                    Read Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No publications found</h4>
                <p class="text-muted">
                    <?php if ($search || $type): ?>
                        Try adjusting your search or filter criteria.
                    <?php else: ?>
                        No publications have been approved yet.
                    <?php endif; ?>
                </p>
                <?php if ($search || $type): ?>
                    <a href="publications.php" class="btn btn-primary-custom">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Results Summary -->
        <?php if (!empty($publications)): ?>
            <div class="text-center mt-5">
                <p class="text-muted">
                    Showing <?php echo count($publications); ?> publication(s)
                    <?php if ($type): ?>
                        in <?php echo ucfirst(htmlspecialchars($type)); ?>
                    <?php endif; ?>
                    <?php if ($search): ?>
                        for "<?php echo htmlspecialchars($search); ?>"
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Call to Action -->
    <?php if (!is_logged_in()): ?>
    <div class="container mt-5">
        <div class="text-center py-5 bg-white rounded-3 shadow-sm">
            <h3 class="mb-3" style="color: var(--primary-blue);">
                <i class="fas fa-pen"></i> Want to Submit Your Work?
            </h3>
            <p class="text-muted mb-4">
                Join our community of writers and contributors. Share your publications with the BatState community.
            </p>
            <div>
                <a href="register.php" class="btn btn-primary-custom btn-lg me-3">
                    <i class="fas fa-user-plus"></i> Register Now
                </a>
                <a href="login.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="footer-custom mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <img src="logo.jpg" alt="The FISHERMAN Logo" class="footer-logo">
                    <h5>The FISHERMAN</h5>
                    <p>Official Student Publication of Batangas State University, ARASOF Nasugbu</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white-50 text-decoration-none">Home</a></li>
                        <li><a href="publications.php" class="text-white-50 text-decoration-none">Publications</a></li>
                        <li><a href="about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li><a href="contact.php" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Info</h5>
                    <p><i class="fas fa-map-marker-alt"></i> Batangas State University, ARASOF Nasugbu</p>
                    <p><i class="fas fa-envelope"></i> fisherman@batstate.edu.ph</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4 bg-white-50">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 The FISHERMAN. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
