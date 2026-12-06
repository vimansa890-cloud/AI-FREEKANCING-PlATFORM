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

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["assignment_id"], $_POST["status"])) {
    $assignment_id = (int) $_POST["assignment_id"];
    $project_id = (int) $_POST["project_id"];
    $allowed_statuses = ["In Progress", "Completed", "Cancelled"];
    $new_status = in_array($_POST["status"], $allowed_statuses, true) ? $_POST["status"] : "In Progress";

    $conn->begin_transaction();
    try {
        if ($new_status === "Completed") {
            $stmt = $conn->prepare(
                "UPDATE assignment SET Status = ?, CompletedAt = NOW(), UpdatedAt = NOW() WHERE AssignmentID = ?"
            );
            $stmt->bind_param("si", $new_status, $assignment_id);
        } else {
            $stmt = $conn->prepare(
                "UPDATE assignment SET Status = ?, UpdatedAt = NOW() WHERE AssignmentID = ?"
            );
            $stmt->bind_param("si", $new_status, $assignment_id);
        }
        $stmt->execute();
        $stmt->close();

        if ($new_status === "Completed" && $project_id > 0) {
            $pUpd = $conn->prepare("UPDATE project SET Status = 'Completed', UpdatedAt = NOW() WHERE ProjectID = ?");
            $pUpd->bind_param("i", $project_id);
            $pUpd->execute();
            $pUpd->close();
        }

        $conn->commit();
        $message = "Assignment status updated to " . $new_status . ".";
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Failed to update assignment: " . $e->getMessage();
    }
}

if ($client_id) {
    $stmt = $conn->prepare(
        "SELECT a.AssignmentID, a.ProposalID, a.AgreedAmount, a.AssignedAt, a.DueAt, a.CompletedAt, a.Status,
                p.ProjectID, p.Title AS ProjectTitle,
                u.FirstName AS FreelancerFirst, u.LastName AS FreelancerLast
         FROM assignment a
         JOIN proposal pr ON a.ProposalID = pr.ProposalID
         JOIN project p ON pr.ProjectID = p.ProjectID
         JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
         JOIN useraccount u ON f.UserID = u.UserID
         WHERE p.ClientID = ?
         ORDER BY a.AssignmentID DESC"
    );
    $stmt->bind_param("i", $client_id);
} else {
    $stmt = $conn->prepare(
        "SELECT a.AssignmentID, a.ProposalID, a.AgreedAmount, a.AssignedAt, a.DueAt, a.CompletedAt, a.Status,
                p.ProjectID, p.Title AS ProjectTitle,
                cu.FirstName AS ClientFirst, cu.LastName AS ClientLast, c.OrganizationName
         FROM assignment a
         JOIN proposal pr ON a.ProposalID = pr.ProposalID
         JOIN project p ON pr.ProjectID = p.ProjectID
         JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
         JOIN client c ON p.ClientID = c.ClientID
         JOIN useraccount cu ON c.UserID = cu.UserID
         WHERE f.UserID = ?
         ORDER BY a.AssignmentID DESC"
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
    <title>Assignments - AI Freelance Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="../projects/view_projects.php">Browse Projects</a>
        <a href="../proposals/manage_proposals.php">Proposals</a>
        <a href="../freelancers/profile.php">My Profile</a>
        <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2>Project Assignments</h2>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?= htmlspecialchars($row["ProjectTitle"]) ?></h3>
                <?php if ($client_id): ?>
                    <p><strong>Freelancer:</strong> <?= htmlspecialchars(($row["FreelancerFirst"] ?? "") . " " . ($row["FreelancerLast"] ?? "")) ?></p>
                <?php else: ?>
                    <?php
                    $clientName = !empty($row["OrganizationName"])
                        ? $row["OrganizationName"]
                        : trim(($row["ClientFirst"] ?? "") . " " . ($row["ClientLast"] ?? ""));
                    ?>
                    <p><strong>Client:</strong> <?= htmlspecialchars($clientName ?: "Client") ?></p>
                <?php endif; ?>
                <p>
                    <strong>Agreed Amount:</strong> <?= number_format((float)$row["AgreedAmount"], 2) ?> |
                    <strong>Status:</strong> <?= htmlspecialchars($row["Status"]) ?>
                </p>
                <p>
                    <strong>Assigned:</strong> <?= htmlspecialchars($row["AssignedAt"]) ?> |
                    <strong>Due:</strong> <?= htmlspecialchars($row["DueAt"]) ?>
                    <?php if (!empty($row["CompletedAt"])): ?>
                        | <strong>Completed:</strong> <?= htmlspecialchars($row["CompletedAt"]) ?>
                    <?php endif; ?>
                </p>

                <form method="POST" style="display:flex; gap:10px; align-items:center; max-width:340px;">
                    <input type="hidden" name="assignment_id" value="<?= (int)$row["AssignmentID"] ?>">
                    <input type="hidden" name="project_id" value="<?= (int)$row["ProjectID"] ?>">
                    <select name="status" style="margin:0;">
                        <option value="In Progress" <?= $row["Status"] === "In Progress" ? "selected" : "" ?>>In Progress</option>
                        <option value="Completed" <?= $row["Status"] === "Completed" ? "selected" : "" ?>>Completed</option>
                        <option value="Cancelled" <?= $row["Status"] === "Cancelled" ? "selected" : "" ?>>Cancelled</option>
                    </select>
                    <button type="submit" style="width:auto;">Update</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card">
            <p>No assignments found yet. Accept a proposal in Proposals to create an assignment.</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>