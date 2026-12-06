<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$project_id = isset($_GET["project_id"]) ? (int) $_GET["project_id"] : 0;
$project = null;
$message = "";
$error = "";

if ($project_id > 0) {
    $stmt = $conn->prepare("SELECT project_id, title, budget, ai_category FROM projects WHERE project_id = ?");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $project = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $project_id = (int) $_POST["project_id"];
    $freelancer_id = (int) $_SESSION["user_id"];
    $bid_amount = (float) $_POST["bid_amount"];
    $delivery_days = (int) $_POST["delivery_days"];
    $cover_letter = trim($_POST["cover_letter"]);

    if ($project_id <= 0 || $bid_amount <= 0 || $delivery_days <= 0 || empty($cover_letter)) {
        $error = "Please fill in all proposal details properly.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO proposals (project_id, freelancer_id, bid_amount, delivery_days, cover_letter, status) VALUES (?, ?, ?, ?, ?, 'Pending')"
        );
        $stmt->bind_param("iidis", $project_id, $freelancer_id, $bid_amount, $delivery_days, $cover_letter);

        if ($stmt->execute()) {
            $message = "Proposal submitted successfully!";
        } else {
            $error = "Failed to submit proposal: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Proposal - AI Freelance Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="../projects/view_projects.php">Browse Projects</a>
        <a href="manage_proposals.php">My Proposals</a>
        <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
    </div>
</div>

<div class="card form-box">
    <h2>Submit a Proposal</h2>
    <?php if ($project): ?>
        <p><strong>Project:</strong> <?= htmlspecialchars($project["title"]) ?> (<?= htmlspecialchars($project["ai_category"]) ?>) — Client Budget: $<?= number_format((float)$project["budget"], 2) ?></p>
    <?php endif; ?>

    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <form method="POST">
        <input type="hidden" name="project_id" value="<?= $project_id ?>">

        <label>Your Bid Amount (USD)</label>
        <input type="number" name="bid_amount" step="0.01" min="1" required>

        <label>Estimated Delivery Time (Days)</label>
        <input type="number" name="delivery_days" min="1" required>

        <label>Cover Letter & AI Technical Approach</label>
        <textarea name="cover_letter" rows="5" placeholder="Explain your AI models, tools, past experience, and implementation plan..." required></textarea>

        <button type="submit">Send Proposal</button>
    </form>
</div>
</body>
</html>