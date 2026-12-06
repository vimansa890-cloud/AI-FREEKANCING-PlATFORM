<?php
session_start();
require_once "../config/db.php";

$selected_category = isset($_GET["category"]) ? trim($_GET["category"]) : "";

if ($selected_category !== "" && $selected_category !== "All") {
    $stmt = $conn->prepare(
        "SELECT p.project_id, p.title, p.ai_category, p.budget, p.deadline, p.description, p.status, u.full_name AS client_name
         FROM projects p
         LEFT JOIN users u ON p.client_id = u.user_id
         WHERE p.ai_category = ?
         ORDER BY p.project_id DESC"
    );
    $stmt->bind_param("s", $selected_category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query(
        "SELECT p.project_id, p.title, p.ai_category, p.budget, p.deadline, p.description, p.status, u.full_name AS client_name
         FROM projects p
         LEFT JOIN users u ON p.client_id = u.user_id
         ORDER BY p.project_id DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Browse AI Projects - AI Freelance Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="post_project.php">Post Project</a>
        <?php if (isset($_SESSION["user_id"])): ?>
            <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
        <?php else: ?>
            <a href="../auth/login.php">Login</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2>Available AI Projects</h2>
        <form method="GET">
            <label>Filter by AI Category</label>
            <select name="category" onchange="this.form.submit()">
                <option value="All">All Categories</option>
                <?php
                $categories = [
                    "Machine Learning",
                    "Natural Language Processing (NLP)",
                    "Computer Vision",
                    "Generative AI & LLMs",
                    "Data Analytics & Forecasting"
                ];
                foreach ($categories as $cat):
                    $isSelected = ($selected_category === $cat) ? "selected" : "";
                ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= $isSelected ?>><?= htmlspecialchars($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?= htmlspecialchars($row["title"]) ?></h3>
                <p>
                    <strong>Category:</strong> <?= htmlspecialchars($row["ai_category"]) ?> |
                    <strong>Budget:</strong> $<?= number_format((float)$row["budget"], 2) ?> |
                    <strong>Deadline:</strong> <?= htmlspecialchars($row["deadline"]) ?> |
                    <strong>Status:</strong> <?= htmlspecialchars($row["status"]) ?>
                </p>
                <p><strong>Client:</strong> <?= htmlspecialchars($row["client_name"] ?? "Client") ?></p>
                <p><?= nl2br(htmlspecialchars($row["description"])) ?></p>
                <a href="../proposals/submit_proposal.php?project_id=<?= (int)$row["project_id"] ?>">Submit Proposal</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card">
            <p>No AI projects found for the selected filter.</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>