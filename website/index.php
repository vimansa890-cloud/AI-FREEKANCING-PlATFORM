<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Projects & Services Freelancing Platform</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="index.php">Home</a>
        <?php if (isset($_SESSION["user_id"])): ?>
            <a href="projects/view_projects.php">Browse Projects</a>
            <a href="services/manage_services.php">AI Services</a>
            <?php if (!empty($_SESSION["client_id"])): ?>
                <a href="projects/post_project.php">Post Project</a>
            <?php endif; ?>
            <a href="proposals/manage_proposals.php">Proposals</a>
            <a href="assignments/manage_assignments.php">Assignments</a>
            <a href="reviews/manage_reviews.php">Reviews</a>
            <a href="payments/manage_payments.php">Payments</a>
            <a href="freelancers/profile.php">My Profile</a>
            <a href="auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
        <?php else: ?>
            <a href="auth/login.php">Login</a>
            <a href="auth/register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <?php if (isset($_SESSION["user_id"])): ?>
        <div class="card">
            <h1>AI Projects & Services Freelancing Platform</h1>
            <p>Welcome, <strong><?= htmlspecialchars($_SESSION["full_name"]) ?></strong>! Select an option below to manage your work.</p>

            <div class="grid-cards">
                <div class="card">
                    <h3>Browse Projects</h3>
                    <p>View available projects and submit proposals.</p>
                    <a href="projects/view_projects.php" class="btn">Open</a>
                </div>

                <?php if (!empty($_SESSION["client_id"])): ?>
                    <div class="card">
                        <h3>Post Project</h3>
                        <p>Create a new AI project listing.</p>
                        <a href="projects/post_project.php" class="btn">Open</a>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <h3>AI Services</h3>
                    <p>Browse or add AI service packages.</p>
                    <a href="services/manage_services.php" class="btn">Open</a>
                </div>

                <div class="card">
                    <h3>Proposals & Assignments</h3>
                    <p>Manage proposals and track assignments.</p>
                    <a href="assignments/manage_assignments.php" class="btn">Open</a>
                </div>

                <div class="card">
                    <h3>Reviews & Payments</h3>
                    <p>Record payments and view reviews.</p>
                    <a href="payments/manage_payments.php" class="btn">Open</a>
                </div>

                <div class="card">
                    <h3>My Profile</h3>
                    <p>Update your profile details and skills.</p>
                    <a href="freelancers/profile.php" class="btn">Open</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <h1>AI Projects & Services Freelancing Platform</h1>
            <p>A simple platform connecting clients and AI freelancers.</p>
            <div class="grid-cards">
                <div class="card">
                    <h3>Login</h3>
                    <p>Sign in to your existing account.</p>
                    <a href="auth/login.php" class="btn">Login</a>
                </div>
                <div class="card">
                    <h3>Register</h3>
                    <p>Create a new client or freelancer account.</p>
                    <a href="auth/register.php" class="btn">Register</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>