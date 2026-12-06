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

// Handle Review Submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit_review"])) {
    $assignment_id = (int) $_POST["assignment_id"];
    $rating = (int) $_POST["rating"];
    $comment = trim($_POST["comment"]);
    $comment = $comment === "" ? null : $comment;

    if ($assignment_id <= 0 || $rating < 1 || $rating > 5) {
        $error = "Please select an assignment and a rating between 1 and 5.";
    } else {
        // Verify assignment belongs to this user (either as client or freelancer)
        if ($client_id) {
            $chk = $conn->prepare(
                "SELECT a.AssignmentID
                 FROM assignment a
                 JOIN proposal pr ON a.ProposalID = pr.ProposalID
                 JOIN project p ON pr.ProjectID = p.ProjectID
                 WHERE a.AssignmentID = ? AND p.ClientID = ?"
            );
            $chk->bind_param("ii", $assignment_id, $client_id);
        } else {
            $chk = $conn->prepare(
                "SELECT a.AssignmentID
                 FROM assignment a
                 JOIN proposal pr ON a.ProposalID = pr.ProposalID
                 JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
                 WHERE a.AssignmentID = ? AND f.UserID = ?"
            );
            $chk->bind_param("ii", $assignment_id, $uid);
        }

        $chk->execute();
        $validAssignment = $chk->get_result()->fetch_assoc();
        $chk->close();

        if (!$validAssignment) {
            $error = "Invalid assignment selection.";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO review (AssignmentID, ReviewerUserID, Rating, Comment, CreatedAt)
                 VALUES (?, ?, ?, ?, NOW())"
            );
            $stmt->bind_param("iiis", $assignment_id, $uid, $rating, $comment);
            if ($stmt->execute()) {
                $message = "Review submitted successfully!";
            } else {
                $error = "Failed to submit review: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// Fetch assignments available for the current user to review
if ($client_id) {
    $aStmt = $conn->prepare(
        "SELECT a.AssignmentID, a.Status, p.Title AS ProjectTitle,
                u.FirstName AS FreelancerFirst, u.LastName AS FreelancerLast
         FROM assignment a
         JOIN proposal pr ON a.ProposalID = pr.ProposalID
         JOIN project p ON pr.ProjectID = p.ProjectID
         JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
         JOIN useraccount u ON f.UserID = u.UserID
         WHERE p.ClientID = ?
         ORDER BY a.AssignmentID DESC"
    );
    $aStmt->bind_param("i", $client_id);
} else {
    $aStmt = $conn->prepare(
        "SELECT a.AssignmentID, a.Status, p.Title AS ProjectTitle,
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
    $aStmt->bind_param("i", $uid);
}
$aStmt->execute();
$assignments = $aStmt->get_result();

// Fetch existing reviews related to user's assignments or written by user
if ($client_id) {
    $rStmt = $conn->prepare(
        "SELECT r.ReviewID, r.AssignmentID, r.Rating, r.Comment, r.CreatedAt,
                p.Title AS ProjectTitle,
                ru.FirstName AS ReviewerFirst, ru.LastName AS ReviewerLast
         FROM review r
         JOIN assignment a ON r.AssignmentID = a.AssignmentID
         JOIN proposal pr ON a.ProposalID = pr.ProposalID
         JOIN project p ON pr.ProjectID = p.ProjectID
         JOIN useraccount ru ON r.ReviewerUserID = ru.UserID
         WHERE p.ClientID = ? OR r.ReviewerUserID = ?
         ORDER BY r.ReviewID DESC"
    );
    $rStmt->bind_param("ii", $client_id, $uid);
} else {
    $rStmt = $conn->prepare(
        "SELECT r.ReviewID, r.AssignmentID, r.Rating, r.Comment, r.CreatedAt,
                p.Title AS ProjectTitle,
                ru.FirstName AS ReviewerFirst, ru.LastName AS ReviewerLast
         FROM review r
         JOIN assignment a ON r.AssignmentID = a.AssignmentID
         JOIN proposal pr ON a.ProposalID = pr.ProposalID
         JOIN project p ON pr.ProjectID = p.ProjectID
         JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
         JOIN useraccount ru ON r.ReviewerUserID = ru.UserID
         WHERE f.UserID = ? OR r.ReviewerUserID = ?
         ORDER BY r.ReviewID DESC"
    );
    $rStmt->bind_param("ii", $uid, $uid);
}
$rStmt->execute();
$reviews = $rStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reviews - AI Freelance Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="../projects/view_projects.php">Browse Projects</a>
        <a href="../proposals/manage_proposals.php">Proposals</a>
        <a href="../assignments/manage_assignments.php">Assignments</a>
        <a href="manage_reviews.php">Reviews</a>
        <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
    </div>
</div>

<div class="container">
    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <!-- Submit Review Form -->
    <div class="card form-box" style="max-width: 650px;">
        <h2>Leave a Review</h2>
        <?php if ($assignments && $assignments->num_rows > 0): ?>
            <form method="POST">
                <input type="hidden" name="submit_review" value="1">

                <label>Select Assignment</label>
                <select name="assignment_id" required>
                    <option value="">-- Choose an Assignment --</option>
                    <?php while ($asg = $assignments->fetch_assoc()): ?>
                        <?php
                        $partner = $client_id
                            ? trim(($asg["FreelancerFirst"] ?? "") . " " . ($asg["FreelancerLast"] ?? ""))
                            : (!empty($asg["OrganizationName"])
                                ? $asg["OrganizationName"]
                                : trim(($asg["ClientFirst"] ?? "") . " " . ($asg["ClientLast"] ?? "")));
                        ?>
                        <option value="<?= (int)$asg["AssignmentID"] ?>">
                            #<?= (int)$asg["AssignmentID"] ?> - <?= htmlspecialchars($asg["ProjectTitle"]) ?> (<?= htmlspecialchars($partner) ?> | <?= htmlspecialchars($asg["Status"]) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Rating (1 to 5)</label>
                <select name="rating" required>
                    <option value="5">5 - Excellent</option>
                    <option value="4">4 - Very Good</option>
                    <option value="3">3 - Good</option>
                    <option value="2">2 - Fair</option>
                    <option value="1">1 - Poor</option>
                </select>

                <label>Comment (Optional)</label>
                <textarea name="comment" rows="4" placeholder="Share feedback on communication, quality, and delivery..."></textarea>

                <button type="submit">Submit Review</button>
            </form>
        <?php else: ?>
            <p>No assignments available to review yet.</p>
        <?php endif; ?>
    </div>

    <!-- Reviews List -->
    <div class="card" style="max-width: 650px; margin: 20px auto;">
        <h3>Recent Reviews</h3>
        <?php if ($reviews && $reviews->num_rows > 0): ?>
            <?php while ($rev = $reviews->fetch_assoc()): ?>
                <div style="padding:12px 0; border-top:1px solid #e5e7eb;">
                    <div>
                        <strong><?= htmlspecialchars($rev["ProjectTitle"]) ?></strong> —
                        <strong>Rating:</strong> <?= (int)$rev["Rating"] ?> / 5
                    </div>
                    <p style="margin:6px 0;">
                        <strong>By:</strong> <?= htmlspecialchars(($rev["ReviewerFirst"] ?? "") . " " . ($rev["ReviewerLast"] ?? "")) ?>
                        | <strong>Date:</strong> <?= htmlspecialchars($rev["CreatedAt"]) ?>
                    </p>
                    <?php if (!empty($rev["Comment"])): ?>
                        <p style="margin:0;"><?= nl2br(htmlspecialchars($rev["Comment"])) ?></p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No reviews submitted yet.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>