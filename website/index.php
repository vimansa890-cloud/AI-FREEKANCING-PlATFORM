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
        <a href="projects/view_projects.php">Browse Projects</a>
        <a href="projects/post_project.php">Post Project</a>
        <a href="proposals/manage_proposals.php">Proposals</a>
        <a href="freelancers/profile.php">My Profile</a>
        <a href="assignments/manage_assignments.php">Assignments
        <a href="reviews/manage_reviews.php">Reviews</a>
        <a href="services/manage_services.php">AI Services</a>
        <a href="payments/manage_payments.php">Payments</a>
        </a>
        <?php if (isset($_SESSION["user_id"])): ?>
            <a href="auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
        <?php else: ?>
            <a href="auth/login.php">Login</a>
            <a href="auth/register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <div class="card">
        <h1>Welcome to AI Projects & Services Freelancing Platform</h1>
        <?php if (isset($_SESSION["user_id"])): ?>
            <p>Logged in as <strong><?= htmlspecialchars($_SESSION["full_name"]) ?></strong> (Role: <strong><?= htmlspecialchars($_SESSION["role"]) ?></strong>)</p>
        <?php else: ?>
            <p>Connect organizations with AI specialists in Machine Learning, NLP, Computer Vision, Generative AI, and Data Analytics.</p>
            <p><a href="auth/register.php">Create an account</a> or <a href="auth/login.php">Log in</a> to get started.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
