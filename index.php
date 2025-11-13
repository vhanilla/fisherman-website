<?php
require_once 'config.php';
require_once 'functions.php';

// Get featured publication
$featured = get_featured_publication();

// Get latest publications
$latest_publications = get_publications('1', null, null, 6);

// Get publications by type for filtering
$magazines = get_publications('1', 'magazine', null, 3);
$tabloids = get_publications('1', 'tabloid', null, 3);
$newsletters = get_publications('1', 'newsletter', null, 3);
$literary_pieces = get_publications('1', 'literary_piece', null, 3);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Official Student Publication</title>
    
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
                <img src="logo.jpg" alt="The FISHERMAN Logo">
                The FISHERMAN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="publications.php">Edition</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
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
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
        </div>
    </section>

    <!-- Featured Publication -->
    <?php if ($featured): ?>
    <section class="featured-section">
        <div class="container">
            <div class="featured-publication">
                <span class="featured-badge"><i class="fas fa-star"></i> Featured Publication</span>
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <img src="uploads/<?php echo htmlspecialchars($featured['cover_image']); ?>" 
                             alt="<?php echo htmlspecialchars($featured['title']); ?>" 
                             class="img-fluid rounded shadow">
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
                        </div>
                        <a href="<?php echo htmlspecialchars($featured['link'] ?? '#'); ?>" 
                           target="_blank" 
                           class="btn-read-now">
                            <i class="fas fa-external-link-alt"></i> Read Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>


    <!-- Publication Types -->
    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-5" style="color: var(--primary-blue);">
                <i class="fas fa-layer-group"></i> Browse by Type
            </h2>
            
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-book fa-3x" style="color: var(--primary-blue);"></i>
                        </div>
                        <h4>Magazines</h4>
                        <p class="text-muted">Comprehensive publications featuring various content</p>
                        <a href="publications.php?type=magazine" class="btn btn-outline-primary">View Magazines</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-newspaper fa-3x" style="color: var(--secondary-orange);"></i>
                        </div>
                        <h4>Tabloids</h4>
                        <p class="text-muted">News and current events from campus</p>
                        <a href="publications.php?type=tabloid" class="btn btn-outline-primary">View Tabloids</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-envelope fa-3x" style="color: var(--accent-silver);"></i>
                        </div>
                        <h4>Newsletters</h4>
                        <p class="text-muted">Regular updates and announcements</p>
                        <a href="publications.php?type=newsletter" class="btn btn-outline-primary">View Newsletters</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-feather fa-3x" style="color: var(--primary-blue);"></i>
                        </div>
                        <h4>Literary Pieces</h4>
                        <p class="text-muted">Creative writing and literary works</p>
                        <a href="publications.php?type=literary_piece" class="btn btn-outline-primary">View Literary</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-custom">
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
