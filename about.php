<?php
require_once 'config.php';
require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - The FISHERMAN</title>
    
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
                        <a class="nav-link text-white" href="publications.php">Publications</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" href="about.php">About</a>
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
    <div class="hero-section">
        <div class="container">
        </div>
    </div>

    <!-- About Content -->
    <div class="container py-5">
        <!-- Mission Section -->
        <div class="row mb-5">
            <div class="col-lg-6">
                <div class="dashboard-card h-100">
                    <h2 class="mb-4" style="color: var(--primary-blue);">
                        <i class="fas fa-bullseye"></i> Our Mission
                    </h2>
                    <p class="lead">
                        To serve as the voice of Batangas State University, ARASOF Nasugbu students, 
                        providing a platform for creative expression, journalistic excellence, and community engagement.
                    </p>
                    <p>
                        We are committed to publishing high-quality content that informs, educates, 
                        and inspires our community while upholding the values of truth, integrity, and journalistic ethics.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="dashboard-card h-100">
                    <h2 class="mb-4" style="color: var(--primary-blue);">
                        <i class="fas fa-eye"></i> Our Vision
                    </h2>
                    <p class="lead">
                        To become the leading student publication in the region, recognized for our 
                        commitment to excellence in journalism and creative writing.
                    </p>
                    <p>
                        We envision a community where every student has the opportunity to share their 
                        voice, develop their skills, and contribute to meaningful discourse on campus and beyond.
                    </p>
                </div>
            </div>
        </div>

        <!-- History Section -->
        <div class="dashboard-card mb-5">
            <h2 class="mb-4" style="color: var(--primary-blue);">
                <i class="fas fa-history"></i> Our History
            </h2>
            <div class="row">
                <div class="col-md-8">
                    <p class="lead">
                        The FISHERMAN has been the official student publication of Batangas State University, 
                        ARASOF Nasugbu since our establishment.
                    </p>
                    <p>
                        Named after the fishing heritage of Nasugbu, our publication symbolizes the act of 
                        catching and sharing stories, ideas, and knowledge that enrich our academic community. 
                        Just as fishermen cast their nets into the sea, we cast our words into the world, 
                        hoping to capture the attention and imagination of our readers.
                    </p>
                    <p>
                        Over the years, we have evolved from a traditional print publication to a digital-first 
                        platform, embracing technology while maintaining our commitment to quality journalism 
                        and creative expression.
                    </p>
                </div>
                <div class="col-md-4">
                    <img src="logo.jpg" alt="The FISHERMAN Logo" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>

        <!-- What We Publish -->
        <div class="dashboard-card mb-5">
            <h2 class="mb-4" style="color: var(--primary-blue);">
                <i class="fas fa-book-open"></i> What We Publish
            </h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-book fa-3x" style="color: var(--primary-blue);"></i>
                        </div>
                        <h4>Magazines</h4>
                        <p class="text-muted">Comprehensive publications featuring campus news, features, and literary works</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-newspaper fa-3x" style="color: var(--secondary-orange);"></i>
                        </div>
                        <h4>Tabloids</h4>
                        <p class="text-muted">News-focused publications covering current events and campus happenings</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-envelope fa-3x" style="color: var(--accent-silver);"></i>
                        </div>
                        <h4>Newsletters</h4>
                        <p class="text-muted">Regular updates and announcements for the university community</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-feather fa-3x" style="color: var(--primary-blue);"></i>
                        </div>
                        <h4>Literary Pieces</h4>
                        <p class="text-muted">Poetry, short stories, essays, and creative writing from students</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Join Us Section -->
        <div class="dashboard-card">
            <h2 class="mb-4" style="color: var(--primary-blue);">
                <i class="fas fa-users"></i> Join Our Team
            </h2>
            <div class="row align-items-center">
                <div class="col-md-8">
                    <p class="lead">
                        Are you passionate about writing, journalism, or creative expression?
                    </p>
                    <p>
                        The FISHERMAN welcomes contributions from all BatState students. Whether you're 
                        an aspiring journalist, creative writer, photographer, or designer, there's a place 
                        for you in our publication.
                    </p>
                    <div class="mt-4">
                        <h5>How to Get Involved:</h5>
                        <ul>
                            <li>Register for an account to submit your work</li>
                            <li>Join our editorial team (contact us for details)</li>
                            <li>Attend our workshops and training sessions</li>
                            <li>Follow us on social media for updates</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <?php if (is_logged_in()): ?>
                            <a href="dashboard.php" class="btn btn-primary-custom btn-lg">
                                <i class="fas fa-upload"></i> Submit Your Work
                            </a>
                        <?php else: ?>
                            <a href="register.php" class="btn btn-primary-custom btn-lg">
                                <i class="fas fa-user-plus"></i> Join Now
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="container py-5">
        <div class="dashboard-card">
            <h2 class="mb-4" style="color: var(--primary-blue);">
                <i class="fas fa-envelope"></i> Get in Touch
            </h2>
            <div class="row">
                <div class="col-md-6">
                    <h5>Contact Information</h5>
                    <p><strong>Email:</strong> fisherman@batstate.edu.ph</p>
                    <p><strong>Location:</strong> Batangas State University, ARASOF Nasugbu</p>
                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                    
                    <div class="mt-4">
                        <h5>Follow Us</h5>
                        <div class="d-flex gap-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-facebook"></i> Facebook
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-instagram"></i> Instagram
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-youtube"></i> YouTube
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5>Send us a Message</h5>
                    <form>
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name">
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Your Email">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" rows="4" placeholder="Your Message"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-custom mt-auto">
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
