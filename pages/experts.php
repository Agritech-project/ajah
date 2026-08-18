<?php
// --- Auth guard: block access unless the user is logged in as a buyer ---
session_start();
  


// Adjust these session keys to match whatever your login script actually sets.
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'buyer') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AgriTech | Expert Dashboard</title>

    <link rel="stylesheet" href="../Assets/expert.css">
    <link rel="stylesheet" href="../Assets/components.css">
    <link rel="stylesheet" href="../Assets/index.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <header class="nav-container">
        <nav class="navbar">
            <a href="#" class="navbar-logo">Agri<span>Tech</span>.</a>
            <ul class="navbar-nav">
                <li class="nav-item active"><a href="index.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="marketplace.php" class="nav-link">Marketplace</a></li>
                <li class="nav-item">
                    <a href="about.php" class="nav-link">About</a>

                </li>
                <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
                <li class="nav-item"><a href="reviews.php" class="nav-link">Reviews</a></li>
            </ul>

            <div class="navbar-actions">
                <button class="btn btn-primary">
                    <a href="../beckend/login.php">Login</a>
                </button>
                <button class="btn btn-secondary">
                    <a href="../beckend/register.php">Sign In</a>
                </button>
            </div>
        </nav>
        <!-- Mobile Menu -->

        <button class="mobile-menu">

            <i class="bx bx-menu"></i>

        </button>

    </header>

    <!-- =========================
         SIDEBAR
    ========================== -->

    <aside class="sidebar">

        <div class="logo">

            <div>
                <h2>Agr<span>Tech</span></h2>
                <span>Expert Portal</span>
            </div>
        </div>


        <!-- Navigation -->

        <nav class="sidebar-nav">

            <a href="#" class="nav-link active">
                <i class="fa-solid fa-chart-line"></i>
                <span>Dashboard</span>
            </a>

            <a href="#" class="nav-link">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Appointments</span>
                <span class="badge">5</span>
            </a>

            <a href="#" class="nav-link">
                <i class="fa-solid fa-comments"></i>
                <span>Messages</span>
                <span class="badge">3</span>
            </a>

            <a href="#" class="nav-link">
                <i class="fa-solid fa-newspaper"></i>
                <span>My Articles</span>
            </a>

            <a href="blog.php" class="nav-link">
                <i class="fa-solid fa-book-open"></i>
                <span>blog</span>
            </a>

            <a href="reviews.php" class="nav-link">
                <i class="fa-solid fa-star"></i>
                <span>Reviews</span>
            </a>

            <a href="#" class="nav-link">
                <i class="fa-solid fa-user"></i>
                <span>My Profile</span>
            </a>

        </nav>


        <!-- Sidebar Bottom -->

        <div class="sidebar-bottom">

            <a href="#" class="nav-link">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>

            <a href="login.php" class="nav-link logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- =========================
         MAIN CONTENT
    ========================== -->

    <main class="main-content">


        <div class="exper-com">

            <!-- TOP HEADER -->

            <header class="topbar">

                <div class="mobile-menu">
                    <i class="fa-solid fa-bars"></i>
                </div>

                <div class="page-title">

                    <h1>Expert Dashboard</h1>

                    <p>
                        Welcome back, Dr. Michael.
                        Here's your professional overview.
                    </p>

                </div>


                <div class="topbar-actions">

                    <!-- Search -->

                    <div class="search-box">

                        <i class="fa-solid fa-search"></i>

                        <input type="text" placeholder="Search...">

                    </div>


                    <!-- Notification -->

                    <button class="icon-btn">

                        <i class="fa-regular fa-bell"></i>

                        <span class="notification-dot"></span>

                    </button>


                    <!-- Profile -->

                    <div class="profile">

                        <img src="images/expert-profile.jpg" alt="Expert profile">

                        <div class="profile-info">

                            <strong>Dr. Michael</strong>

                            <span>Agricultural Expert</span>

                        </div>

                        <i class="fa-solid fa-chevron-down"></i>

                    </div>

                </div>

            </header>
        </div>


        <!-- =========================
             DASHBOARD CONTENT
        ========================== -->

        <section class="dashboard-content">


            <!-- WELCOME CARD -->

            <div class="welcome-card">

                <div>

                    <span class="welcome-label">
                        Expert Overview
                    </span>

                    <h2>
                        Grow Knowledge. Empower Farmers.
                    </h2>

                    <p>
                        Manage your consultations, share
                        agricultural knowledge and connect
                        with farmers across the Agro-Tech
                        community.
                    </p>

                    <button class="primary-btn">
                        <i class="fa-solid fa-plus"></i>
                        <a href="../beckend/register.php">Create New Article</a>
                    </button>

                </div>

                <div class="welcome-icon">
                    <i class="fa-solid fa-seedling"></i>
                </div>

            </div>


            <!-- STATISTICS -->

            <div class="stats-grid">


                <!-- Stat 1 -->

                <div class="stat-card">

                    <div class="stat-icon green">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div>

                        <span>Total Farmers Helped</span>

                        <h2>248</h2>

                        <small class="positive">
                            <i class="fa-solid fa-arrow-up"></i>
                            12% this month
                        </small>

                    </div>

                </div>


                <!-- Stat 2 -->

                <div class="stat-card">

                    <div class="stat-icon blue">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <div>

                        <span>Upcoming Appointments</span>

                        <h2>05</h2>

                        <small>
                            Next appointment today
                        </small>

                    </div>

                </div>


                <!-- Stat 3 -->

                <div class="stat-card">

                    <div class="stat-icon orange">
                        <i class="fa-solid fa-newspaper"></i>
                    </div>

                    <div>

                        <span>Published Articles</span>

                        <h2>32</h2>

                        <small class="positive">
                            4 this month
                        </small>

                    </div>

                </div>


                <!-- Stat 4 -->

                <div class="stat-card">

                    <div class="stat-icon purple">
                        <i class="fa-solid fa-star"></i>
                    </div>

                    <div>

                        <span>Average Rating</span>

                        <h2>4.9</h2>

                        <small>
                            Based on 86 reviews
                        </small>

                    </div>

                </div>

            </div>


            <!-- DASHBOARD GRID -->

            <div class="dashboard-grid">


                <!-- APPOINTMENTS -->

                <div class="dashboard-card appointments-card">

                    <div class="card-header">

                        <div>

                            <h3>Upcoming Appointments</h3>

                            <p>
                                Your scheduled consultations
                            </p>

                        </div>

                        <a href="#">
                            View All
                        </a>

                    </div>


                    <div class="appointment-list">


                        <div class="appointment">

                            <div class="appointment-date">

                                <strong>24</strong>

                                <span>JUL</span>

                            </div>

                            <div class="appointment-info">

                                <h4>Farm Disease Consultation</h4>

                                <p>
                                    <i class="fa-regular fa-user"></i>
                                    John Farmer
                                </p>

                                <span class="time">
                                    <i class="fa-regular fa-clock"></i>
                                    10:00 AM
                                </span>

                            </div>

                            <button class="view-btn">
                                View
                            </button>

                        </div>


                        <div class="appointment">

                            <div class="appointment-date">

                                <strong>25</strong>

                                <span>JUL</span>

                            </div>

                            <div class="appointment-info">

                                <h4>Crop Production Advice</h4>

                                <p>
                                    <i class="fa-regular fa-user"></i>
                                    Sarah M.
                                </p>

                                <span class="time">
                                    <i class="fa-regular fa-clock"></i>
                                    02:30 PM
                                </span>

                            </div>

                            <button class="view-btn">
                                View
                            </button>

                        </div>


                        <div class="appointment">

                            <div class="appointment-date">

                                <strong>27</strong>

                                <span>JUL</span>

                            </div>

                            <div class="appointment-info">

                                <h4>Soil Management Consultation</h4>

                                <p>
                                    <i class="fa-regular fa-user"></i>
                                    David K.
                                </p>

                                <span class="time">
                                    <i class="fa-regular fa-clock"></i>
                                    11:00 AM
                                </span>

                            </div>

                            <button class="view-btn">
                                View
                            </button>

                        </div>

                    </div>

                </div>


                <!-- PROFILE COMPLETION -->

                <div class="dashboard-card profile-card">

                    <div class="card-header">

                        <div>

                            <h3>Profile Completion</h3>

                            <p>
                                Complete your professional profile
                            </p>

                        </div>

                    </div>


                    <div class="profile-progress">

                        <div class="progress-circle">

                            <span>85%</span>

                        </div>

                        <div>

                            <h4>Almost there!</h4>

                            <p>
                                Add your certifications and
                                professional experience.
                            </p>

                        </div>

                    </div>

                    <button class="secondary-btn">
                        Complete Profile
                    </button>

                </div>


                <!-- RECENT MESSAGES -->

                <div class="dashboard-card messages-card">

                    <div class="card-header">

                        <div>

                            <h3>Recent Messages</h3>

                            <p>
                                Recent conversations
                            </p>

                        </div>

                        <a href="#">
                            View All
                        </a>

                    </div>


                    <div class="message-list">


                        <div class="message">

                            <img src="images/farmer-1.jpg" alt="Farmer">

                            <div>

                                <h4>John Farmer</h4>

                                <p>
                                    Thank you for the advice
                                    about my crops.
                                </p>

                                <span>
                                    10 minutes ago
                                </span>

                            </div>

                        </div>


                        <div class="message">

                            <img src="images/farmer-2.jpg" alt="Farmer">

                            <div>

                                <h4>Sarah M.</h4>

                                <p>
                                    Can you review my soil report?
                                </p>

                                <span>
                                    1 hour ago
                                </span>

                            </div>

                        </div>


                        <div class="message">

                            <img src="images/farmer-3.jpg" alt="Farmer">

                            <div>

                                <h4>David K.</h4>

                                <p>
                                    I have uploaded the farm images.
                                </p>

                                <span>
                                    3 hours ago
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- QUICK ACTIONS -->

                <div class="dashboard-card quick-actions-card">

                    <div class="card-header">

                        <div>

                            <h3>Quick Actions</h3>

                            <p>
                                Manage your expert activities
                            </p>

                        </div>

                    </div>


                    <div class="quick-actions">

                        <a href="#" class="quick-action">

                            <i class="fa-solid fa-pen-to-square"></i>

                            <span>
                                Write Article
                            </span>

                        </a>


                        <a href="#" class="quick-action">

                            <i class="fa-solid fa-calendar-plus"></i>

                            <span>
                                Manage Schedule
                            </span>

                        </a>


                        <a href="#" class="quick-action">

                            <i class="fa-solid fa-comments"></i>

                            <span>
                                Open Messages
                            </span>

                        </a>


                        <a href="#" class="quick-action">

                            <i class="fa-solid fa-user-gear"></i>

                            <span>
                                Edit Profile
                            </span>

                        </a>

                    </div>

                </div>


                <!-- RECENT ARTICLES -->

                <div class="dashboard-card articles-card">

                    <div class="card-header">

                        <div>

                            <h3>My Recent Articles</h3>

                            <p>
                                Your latest published content
                            </p>

                        </div>

                        <a href="#">
                            View All
                        </a>

                    </div>


                    <div class="article-list">


                        <div class="article">

                            <div class="article-icon">
                                <i class="fa-solid fa-leaf"></i>
                            </div>

                            <div>

                                <h4>
                                    Sustainable Farming Practices
                                </h4>

                                <p>
                                    Published 2 days ago
                                </p>

                            </div>

                            <span class="views">
                                1.2k views
                            </span>

                        </div>


                        <div class="article">

                            <div class="article-icon">
                                <i class="fa-solid fa-wheat-awn"></i>
                            </div>

                            <div>

                                <h4>
                                    Improving Crop Yield
                                </h4>

                                <p>
                                    Published 1 week ago
                                </p>

                            </div>

                            <span class="views">
                                856 views
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        </div>









         <!-- FOOTER DESIGN -->

    <footer class="footer">

    <div class="footer-container">

        <!-- Brand -->
        <div class="footer-column brand-column">

            <div class="footer-logo">
                <i class="fas fa-seedling"></i>
                <span>AgriTech</span>
            </div>

            <p>
                Empowering agriculture through technology,
                collaboration, and innovation.
            </p>

            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>

        </div>


        <!-- Company -->
        <div class="footer-column">

            <h3>Company</h3>

            <a href="about.php">About Us</a>
            <a href="buyer-dashboard.php">Buyer</a>
            <a href="farm2.php">Farmer</a>
            <a href="contact.php">Contact Us</a>

        </div>


        <!-- Services -->
        <div class="footer-column">

            <h3>Services</h3>

            <a href="marketplace.php">Marketplace</a>
            <a href="experts.php">Experts</a>
            <a href="blog.php">Blog</a>

        </div>


        <!-- Support -->
        <div class="footer-column">

            <h3>Support</h3>

            <a href="../beckend/help.php">Help Center</a>
            <a href="../beckend/faq.php">FAQs</a>
            <a href="#">Privacy Policy</a>
            <a href="../beckend/terms.php">Terms & Conditions</a>

        </div>


        <!-- Newsletter -->
        <div class="footer-column newsletter">

            <h3>Stay Updated</h3>

            <p>
                Subscribe to receive agricultural news,
                expert tips, and platform updates.
            </p>

            <form>

                <input
                    type="email"
                    placeholder="Enter your email"
                    required
                >

                <button type="submit">
                    Subscribe
                </button>

            </form>

        </div>

    </div>


    <!-- Bottom Footer -->

    <div class="footer-bottom">

        <p>
            © 2026 Agri-Tech. All Rights Reserved.
        </p>

        <div>

            <a href="#">Privacy Policy</a>

            <span>|</span>

            <a href="../beckend/terms.php">Terms & Conditions</a>

        </div>

    </div>

</footer>
    </main>
</body>

</html>