<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Projects & Services Freelancing Platform</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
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
    <div class="hero-banner">
        <h1>AI Projects & Services Freelancing Platform</h1>
        <p>Connect businesses with specialized AI engineers for Machine Learning, NLP, Computer Vision, and Generative AI solutions.</p>
    </div>

    <?php if (isset($_SESSION["user_id"])): ?>
        <div class="card">
            <h2>Welcome back, <?= htmlspecialchars($_SESSION["full_name"]) ?>!</h2>
            <p>Manage your AI projects, proposals, active assignments, and service listings from your workspace below.</p>

            <div class="grid-cards">
                <div class="stat-card">
                    <h3>Browse AI Projects</h3>
                    <p>Explore open client projects and submit tailored AI proposals.</p>
                    <a href="projects/view_projects.php" class="btn">View Projects</a>
                </div>

                <?php if (!empty($_SESSION["client_id"])): ?>
                    <div class="stat-card">
                        <h3>Post a New Project</h3>
                        <p>Publish your AI requirements, budget, and timeline to hire talent.</p>
                        <a href="projects/post_project.php" class="btn">Post Project</a>
                    </div>
                <?php endif; ?>

                <div class="stat-card">
                    <h3>AI Services Marketplace</h3>
                    <p>Discover ready-made AI solutions or publish your own service packages.</p>
                    <a href="services/manage_services.php" class="btn">Explore Services</a>
                </div>

                <div class="stat-card">
                    <h3>Proposals & Assignments</h3>
                    <p>Review incoming bids, track active milestones, and complete deliveries.</p>
                    <a href="assignments/manage_assignments.php" class="btn">Manage Work</a>
                </div>

                <div class="stat-card">
                    <h3>Payments & Reviews</h3>
                    <p>Record assignment transactions and share verified project feedback.</p>
                    <a href="payments/manage_payments.php" class="btn">View Payments</a>
                </div>

                <div class="stat-card">
                    <h3>Freelancer Profile & Skills</h3>
                    <p>Update your AI portfolio, experience, and verified technical skills.</p>
                    <a href="freelancers/profile.php" class="btn">Edit Profile</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="grid-cards">
            <div class="stat-card">
                <h3>Hire AI Talent</h3>
                <p>Post AI projects, compare technical proposals, and manage milestones securely.</p>
                <a href="auth/register.php" class="btn">Get Started as Client</a>
            </div>
            <div class="stat-card">
                <h3>Offer AI Expertise</h3>
                <p>Showcase your ML, NLP, and GenAI skills, list services, and win projects.</p>
                <a href="auth/register.php" class="btn">Join as Freelancer</a>
            </div>
            <div class="stat-card">
                <h3>Already Have an Account?</h3>
                <p>Sign in to access your dashboard, proposals, assignments, and messages.</p>
                <a href="auth/login.php" class="btn">Sign In</a>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>