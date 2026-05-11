<?php
$page_title = "Member Management System";
require_once 'includes/header.php';
?>

<section class="hero-section text-center text-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 animate-on-scroll">
                <h1 class="display-4 mb-4">Welcome to Member Management System</h1>
                <p class="lead mb-5">Streamline your organization's membership management with our powerful and intuitive platform</p>
                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn btn-primary btn-lg px-4">Go to Dashboard</a>
                        <a href="members/list.php" class="btn btn-outline-light btn-lg px-4">Manage Members</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary btn-lg px-4">Get Started</a>
                        <a href="login.php" class="btn btn-outline-light btn-lg px-4">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="features" class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center animate-on-scroll">
                <h2 class="mb-4">Powerful Features</h2>
                <p class="lead text-muted">Everything you need to manage your members effectively</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4 animate-on-scroll">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-users feature-icon"></i>
                        <h4 class="card-title">Member Management</h4>
                        <p class="card-text">Easily add, edit, and organize member records with our intuitive interface.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 animate-on-scroll" style="transition-delay: 0.1s">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-search feature-icon"></i>
                        <h4 class="card-title">Advanced Search</h4>
                        <p class="card-text">Quickly find members with powerful search and filtering capabilities.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 animate-on-scroll" style="transition-delay: 0.2s">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-chart-line feature-icon"></i>
                        <h4 class="card-title">Reporting</h4>
                        <p class="card-text">Generate detailed reports and analytics on your membership data.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 animate-on-scroll">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71" alt="About our system" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6 animate-on-scroll">
                <h2 class="mb-4">About Our System</h2>
                <p class="lead">A comprehensive solution for member management</p>
                <p>Our Member Management System is designed to streamline your organization's operations, saving you time and resources. With robust security features, customizable fields, and responsive design, you can manage your members anytime, anywhere.</p>
                <p>Whether you're a small club or a large association, our system scales to meet your needs with powerful tools for communication, event management, and financial tracking.</p>
                <a href="register.php" class="btn btn-primary mt-3">Get Started</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>