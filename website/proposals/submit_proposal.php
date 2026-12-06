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

// Ensure logged-in user has a FreelancerID
$freelancer_id = $_SESSION["freelancer_id"] ?? null;
if (!$freelancer_id) {
    $uid = (int) $_SESSION["user_id"];
    $chk = $conn->prepare("SELECT FreelancerID FROM freelancer WHERE UserID = ?");
    $chk->bind_param("i", $uid);
    $chk->execute();
    $res = $chk->get_result()->fetch_assoc();
    $chk->close();

    if ($res) {
        $freelancer_id = (int) $res["FreelancerID"];
    } else {
        $ptitle = "AI Specialist";
        $exp = 0;
        $avail = 1;
        $ins = $conn->prepare(
            "INSERT INTO freelancer (UserID, ProfessionalTitle, Biography, YearsOfExperience, IsAvailable, CreatedAt)
             VALUES (?, ?, '', ?, ?, NOW())"
        );
        $ins->bind_param("isii", $uid, $ptitle, $exp, $avail);
        $ins->execute();
        $freelancer_id = (int) $conn->insert_id;
        $ins->close();
    }
    $_SESSION["freelancer_id"] = $freelancer_id;
}

if ($project_id > 0) {
    $stmt = $conn->prepare("SELECT ProjectID, Title, Budget, ProjectType FROM project WHERE ProjectID = ?");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $project = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $project_id = (int) $_POST["project_id"];
    $bid_amount = (float) $_POST["bid_amount"];
    $delivery_days = (int) $_POST["delivery_days"];
    $cover_letter = trim($_POST["cover_letter"]);

    if ($project_id <= 0 || $bid_amount <= 0 || $delivery_days <= 0 || empty($cover_letter)) {
        $error = "Please fill in all proposal details properly.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO proposal (ProjectID, FreelancerID, CoverLetter, ProposedAmount, EstimatedDeliveryDays, Status, SubmittedAt)
             VALUES (?, ?, ?, ?, ?, 'Pending', NOW())"
        );
        $stmt->bind_param("iisdi", $project_id, $freelancer_id, $cover_letter, $bid_amount, $delivery_days);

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
        <p><strong>Project:</strong> <?= htmlspecialchars($project["Title"]) ?> (<?= htmlspecialchars($project["ProjectType"]) ?>) — Budget: <?= number_format((float)$project["Budget"], 2) ?></p>
    <?php endif; ?>

    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <form method="POST">
        <input type="hidden" name="project_id" value="<?= $project_id ?>">

        <label>Your Proposed Amount</label>
        <input type="number" name="bid_amount" step="0.01" min="1" required>

        <label>Estimated Delivery Time (Days)</label>
        <input type="number" name="delivery_days" min="1" required>

        <label>Cover Letter & AI Technical Approach</label>
        <textarea name="cover_letter" rows="5" required></textarea>

        <button type="submit">Send Proposal</button>
    </form>
</div>
</body>
</html>