<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = (int) $_SESSION["user_id"];
$role = $_SESSION["role"] ?? "Freelancer";
$message = "";

// Handle Client Accept / Reject action
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["proposal_id"], $_POST["action"]) && $role === "Client") {
    $proposal_id = (int) $_POST["proposal_id"];
    $project_id = (int) $_POST["project_id"];
    $action = $_POST["action"] === "Accepted" ? "Accepted" : "Rejected";

    $stmt = $conn->prepare("UPDATE proposals SET status = ? WHERE proposal_id = ?");
    $stmt->bind_param("si", $action, $proposal_id);
    if ($stmt->execute()) {
        if ($action === "Accepted") {
            $upd = $conn->prepare("UPDATE projects SET status = 'In Progress' WHERE project_id = ?");
            $upd->bind_param("i", $project_id);
            $upd->execute();
            $upd->close();
        }
        $message = "Proposal marked as " . $action . ".";
    }
    $stmt->close();
}

if ($role === "Client") {
    $stmt = $conn->prepare(
        "SELECT pr.proposal_id, pr.project_id, pr.bid_amount, pr.delivery_days, pr.cover_letter, pr.status,
                p.title AS project_title, u.full_name AS freelancer_name
         FROM proposals pr
         JOIN projects p ON pr.project_id = p.project_id
         JOIN users u ON pr.freelancer_id = u.user_id
         WHERE p.client_id = ?
         ORDER BY pr.proposal_id DESC"
    );
    $stmt->bind_param("i", $user_id);
} else {
    $stmt = $conn->prepare(
        "SELECT pr.proposal_id, pr.project_id, pr.bid_amount, pr.delivery_days, pr.cover_letter, pr.status,
                p.title AS project_title
         FROM proposals pr
         JOIN projects p ON pr.project_id = p.project_id
         WHERE pr.freelancer_id = ?
         ORDER BY pr.proposal_id DESC"
    );
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Proposals - AI Freelance Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="../projects/view_projects.php">Browse Projects</a>
        <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2><?= $role === "Client" ? "Received Proposals for Your Projects" : "My Submitted Proposals" ?></h2>
        <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?= htmlspecialchars($row["project_title"]) ?></h3>
                <?php if ($role === "Client"): ?>
                    <p><strong>Freelancer:</strong> <?= htmlspecialchars($row["freelancer_name"]) ?></p>
                <?php endif; ?>
                <p>
                    <strong>Bid:</strong> $<?= number_format((float)$row["bid_amount"], 2) ?> |
                    <strong>Delivery:</strong> <?= (int)$row["delivery_days"] ?> days |
                    <strong>Status:</strong> <?= htmlspecialchars($row["status"]) ?>
                </p>
                <p><?= nl2br(htmlspecialchars($row["cover_letter"])) ?></p>

                <?php if ($role === "Client" && $row["status"] === "Pending"): ?>
                    <form method="POST" style="display:flex; gap:10px; max-width:300px;">
                        <input type="hidden" name="proposal_id" value="<?= (int)$row["proposal_id"] ?>">
                        <input type="hidden" name="project_id" value="<?= (int)$row["project_id"] ?>">
                        <button type="submit" name="action" value="Accepted">Accept</button>
                        <button type="submit" name="action" value="Rejected" style="background:#dc2626;">Reject</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card">
            <p>No proposals found.</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>