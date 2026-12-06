<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$uid = (int) $_SESSION["user_id"];
$client_id = $_SESSION["client_id"] ?? null;
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["proposal_id"], $_POST["action"]) && $client_id) {
    $proposal_id = (int) $_POST["proposal_id"];
    $project_id = (int) $_POST["project_id"];
    $action = $_POST["action"] === "Accepted" ? "Accepted" : "Rejected";

    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("UPDATE proposal SET Status = ?, DecisionAt = NOW(), UpdatedAt = NOW() WHERE ProposalID = ?");
        $stmt->bind_param("si", $action, $proposal_id);
        $stmt->execute();
        $stmt->close();

        if ($action === "Accepted") {
            $upd = $conn->prepare("UPDATE project SET Status = 'In Progress', UpdatedAt = NOW() WHERE ProjectID = ?");
            $upd->bind_param("i", $project_id);
            $upd->execute();
            $upd->close();

            // Create assignment if one does not already exist for this proposal
            $chk = $conn->prepare("SELECT AssignmentID FROM assignment WHERE ProposalID = ?");
            $chk->bind_param("i", $proposal_id);
            $chk->execute();
            $existing = $chk->get_result()->fetch_assoc();
            $chk->close();

            if (!$existing) {
                $pStmt = $conn->prepare("SELECT ProposedAmount, EstimatedDeliveryDays FROM proposal WHERE ProposalID = ?");
                $pStmt->bind_param("i", $proposal_id);
                $pStmt->execute();
                $prop = $pStmt->get_result()->fetch_assoc();
                $pStmt->close();

                if ($prop) {
                    $agreed_amount = (float) $prop["ProposedAmount"];
                    $delivery_days = (int) $prop["EstimatedDeliveryDays"];
                    $ins = $conn->prepare(
                        "INSERT INTO assignment (ProposalID, AgreedAmount, AssignedAt, DueAt, Status)
                         VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL ? DAY), 'In Progress')"
                    );
                    $ins->bind_param("idi", $proposal_id, $agreed_amount, $delivery_days);
                    $ins->execute();
                    $ins->close();
                }
            }
        }

        $conn->commit();
        $message = "Proposal marked as " . $action . ".";
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Failed to update proposal: " . $e->getMessage();
    }
}

if ($client_id) {
    $stmt = $conn->prepare(
        "SELECT pr.ProposalID, pr.ProjectID, pr.ProposedAmount, pr.EstimatedDeliveryDays, pr.CoverLetter, pr.Status,
                p.Title AS ProjectTitle, u.FirstName, u.LastName
         FROM proposal pr
         JOIN project p ON pr.ProjectID = p.ProjectID
         JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
         JOIN useraccount u ON f.UserID = u.UserID
         WHERE p.ClientID = ?
         ORDER BY pr.ProposalID DESC"
    );
    $stmt->bind_param("i", $client_id);
} else {
    $stmt = $conn->prepare(
        "SELECT pr.ProposalID, pr.ProjectID, pr.ProposedAmount, pr.EstimatedDeliveryDays, pr.CoverLetter, pr.Status,
                p.Title AS ProjectTitle
         FROM proposal pr
         JOIN project p ON pr.ProjectID = p.ProjectID
         JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
         WHERE f.UserID = ?
         ORDER BY pr.ProposalID DESC"
    );
    $stmt->bind_param("i", $uid);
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
        <a href="../assignments/manage_assignments.php">Assignments</a>
        <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2><?= $client_id ? "Received Proposals for Your Projects" : "My Submitted Proposals" ?></h2>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?= htmlspecialchars($row["ProjectTitle"]) ?></h3>
                <?php if ($client_id): ?>
                    <p><strong>Freelancer:</strong> <?= htmlspecialchars(($row["FirstName"] ?? "") . " " . ($row["LastName"] ?? "")) ?></p>
                <?php endif; ?>
                <p>
                    <strong>Proposed Amount:</strong> <?= number_format((float)$row["ProposedAmount"], 2) ?> |
                    <strong>Delivery:</strong> <?= (int)$row["EstimatedDeliveryDays"] ?> days |
                    <strong>Status:</strong> <?= htmlspecialchars($row["Status"]) ?>
                </p>
                <p><?= nl2br(htmlspecialchars($row["CoverLetter"])) ?></p>

                <?php if ($client_id && $row["Status"] === "Pending"): ?>
                    <form method="POST" style="display:flex; gap:10px; max-width:300px;">
                        <input type="hidden" name="proposal_id" value="<?= (int)$row["ProposalID"] ?>">
                        <input type="hidden" name="project_id" value="<?= (int)$row["ProjectID"] ?>">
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