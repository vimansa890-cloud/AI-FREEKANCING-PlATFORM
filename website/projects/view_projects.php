<?php
session_start();
require_once "../config/db.php";

$selected_type = isset($_GET["project_type"]) ? trim($_GET["project_type"]) : "";

if ($selected_type !== "" && $selected_type !== "All") {
    $stmt = $conn->prepare(
        "SELECT p.ProjectID, p.Title, p.ProjectType, p.Budget, p.Deadline, p.Description, p.Status,
                u.FirstName, u.LastName, c.OrganizationName
         FROM project p
         LEFT JOIN client c ON p.ClientID = c.ClientID
         LEFT JOIN useraccount u ON c.UserID = u.UserID
         WHERE p.ProjectType = ?
         ORDER BY p.ProjectID DESC"
    );
    $stmt->bind_param("s", $selected_type);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query(
        "SELECT p.ProjectID, p.Title, p.ProjectType, p.Budget, p.Deadline, p.Description, p.Status,
                u.FirstName, u.LastName, c.OrganizationName
         FROM project p
         LEFT JOIN client c ON p.ClientID = c.ClientID
         LEFT JOIN useraccount u ON c.UserID = u.UserID
         ORDER BY p.ProjectID DESC"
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
            <label>Filter by Project Type</label>
            <select name="project_type" onchange="this.form.submit()">
                <option value="All">All Types</option>
                <?php
                $types = ["AI Development", "Machine Learning", "Data Analysis", "Programming", "UI UX Design"];
                foreach ($types as $t):
                    $isSelected = ($selected_type === $t) ? "selected" : "";
                ?>
                    <option value="<?= htmlspecialchars($t) ?>" <?= $isSelected ?>><?= htmlspecialchars($t) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
            $clientLabel = !empty($row["OrganizationName"])
                ? $row["OrganizationName"]
                : trim(($row["FirstName"] ?? "") . " " . ($row["LastName"] ?? ""));
            ?>
            <div class="card">
                <h3><?= htmlspecialchars($row["Title"]) ?></h3>
                <p>
                    <strong>Type:</strong> <?= htmlspecialchars($row["ProjectType"]) ?> |
                    <strong>Budget:</strong> <?= number_format((float)$row["Budget"], 2) ?> |
                    <strong>Deadline:</strong> <?= htmlspecialchars($row["Deadline"]) ?> |
                    <strong>Status:</strong> <?= htmlspecialchars($row["Status"]) ?>
                </p>
                <p><strong>Client:</strong> <?= htmlspecialchars($clientLabel ?: "Client") ?></p>
                <p><?= nl2br(htmlspecialchars($row["Description"])) ?></p>
                <a href="../proposals/submit_proposal.php?project_id=<?= (int)$row["ProjectID"] ?>">Submit Proposal</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card">
            <p>No projects found for the selected filter.</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>