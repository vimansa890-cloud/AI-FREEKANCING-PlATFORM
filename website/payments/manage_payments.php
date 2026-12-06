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

// Handle Record Payment
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["record_payment"])) {
    $assignment_id = (int) $_POST["assignment_id"];
    $amount = (float) $_POST["amount"];
    $payment_method = trim($_POST["payment_method"]);
    $txn_ref = trim($_POST["transaction_reference"]);
    $allowed_methods = ["Card", "Bank Transfer", "Wallet", "Escrow"];
    if (!in_array($payment_method, $allowed_methods, true)) {
        $payment_method = "Bank Transfer";
    }

    if ($assignment_id <= 0 || $amount <= 0 || empty($txn_ref)) {
        $error = "Please select an assignment, valid amount, and transaction reference.";
    } else {
        // Verify assignment belongs to user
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
        $valid = $chk->get_result()->fetch_assoc();
        $chk->close();

        if (!$valid) {
            $error = "Invalid assignment selection.";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO payment (AssignmentID, Amount, PaymentMethod, TransactionReference, Status, PaidAt, CreatedAt)
                 VALUES (?, ?, ?, ?, 'Completed', NOW(), NOW())"
            );
            $stmt->bind_param("idss", $assignment_id, $amount, $payment_method, $txn_ref);
            if ($stmt->execute()) {
                $message = "Payment recorded successfully!";
            } else {
                $error = "Failed to record payment: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// Fetch user's assignments for dropdown
if ($client_id) {
    $aStmt = $conn->prepare(
        "SELECT a.AssignmentID, a.AgreedAmount, a.Status, p.Title AS ProjectTitle
         FROM assignment a
         JOIN proposal pr ON a.ProposalID = pr.ProposalID
         JOIN project p ON pr.ProjectID = p.ProjectID
         WHERE p.ClientID = ?
         ORDER BY a.AssignmentID DESC"
    );
    $aStmt->bind_param("i", $client_id);
} else {
    $aStmt = $conn->prepare(
        "SELECT a.AssignmentID, a.AgreedAmount, a.Status, p.Title AS ProjectTitle
         FROM assignment a
         JOIN proposal pr ON a.ProposalID = pr.ProposalID
         JOIN project p ON pr.ProjectID = p.ProjectID
         JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
         WHERE f.UserID = ?
         ORDER BY a.AssignmentID DESC"
    );
    $aStmt->bind_param("i", $uid);
}
$aStmt->execute();
$assignments = $aStmt->get_result();

// Fetch payment records
if ($client_id) {
    $pStmt = $conn->prepare(
        "SELECT pay.PaymentID, pay.AssignmentID, pay.Amount, pay.PaymentMethod, pay.TransactionReference,
                pay.Status, pay.PaidAt, p.Title AS ProjectTitle
         FROM payment pay
         JOIN assignment a ON pay.AssignmentID = a.AssignmentID
         JOIN proposal pr ON a.ProposalID = pr.ProposalID
         JOIN project p ON pr.ProjectID = p.ProjectID
         WHERE p.ClientID = ?
         ORDER BY pay.PaymentID DESC"
    );
    $pStmt->bind_param("i", $client_id);
} else {
    $pStmt = $conn->prepare(
        "SELECT pay.PaymentID, pay.AssignmentID, pay.Amount, pay.PaymentMethod, pay.TransactionReference,
                pay.Status, pay.PaidAt, p.Title AS ProjectTitle
         FROM payment pay
         JOIN assignment a ON pay.AssignmentID = a.AssignmentID
         JOIN proposal pr ON a.ProposalID = pr.ProposalID
         JOIN project p ON pr.ProjectID = p.ProjectID
         JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
         WHERE f.UserID = ?
         ORDER BY pay.PaymentID DESC"
    );
    $pStmt->bind_param("i", $uid);
}
$pStmt->execute();
$payments = $pStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments - AI Freelance Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="../projects/view_projects.php">Browse Projects</a>
        <a href="../services/manage_services.php">AI Services</a>
        <a href="../proposals/manage_proposals.php">Proposals</a>
        <a href="../assignments/manage_assignments.php">Assignments</a>
        <a href="../reviews/manage_reviews.php">Reviews</a>
        <a href="manage_payments.php">Payments</a>
        <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
    </div>
</div>

<div class="container">
    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <!-- Record Payment Form -->
    <div class="card form-box" style="max-width: 650px;">
        <h2>Record Assignment Payment</h2>
        <?php if ($assignments && $assignments->num_rows > 0): ?>
            <form method="POST">
                <input type="hidden" name="record_payment" value="1">

                <label>Select Assignment</label>
                <select name="assignment_id" required>
                    <option value="">-- Choose an Assignment --</option>
                    <?php while ($asg = $assignments->fetch_assoc()): ?>
                        <option value="<?= (int)$asg["AssignmentID"] ?>">
                            #<?= (int)$asg["AssignmentID"] ?> - <?= htmlspecialchars($asg["ProjectTitle"]) ?> (Agreed: <?= number_format((float)$asg["AgreedAmount"], 2) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Amount</label>
                <input type="number" step="0.01" min="0.01" name="amount" required>

                <label>Payment Method</label>
                <select name="payment_method" required>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Card">Card</option>
                    <option value="Escrow">Escrow</option>
                    <option value="Wallet">Wallet</option>
                </select>

                <label>Transaction Reference</label>
                <input type="text" name="transaction_reference" placeholder="e.g., TXN-2026-001" required>

                <button type="submit">Save Payment</button>
            </form>
        <?php else: ?>
            <p>No assignments available for payment yet.</p>
        <?php endif; ?>
    </div>

    <!-- Payment History -->
    <div class="card" style="max-width: 750px; margin: 20px auto;">
        <h3>Payment History</h3>
        <?php if ($payments && $payments->num_rows > 0): ?>
            <?php while ($pay = $payments->fetch_assoc()): ?>
                <div style="padding:12px 0; border-top:1px solid #e5e7eb;">
                    <div>
                        <strong><?= htmlspecialchars($pay["ProjectTitle"]) ?></strong> —
                        <strong><?= number_format((float)$pay["Amount"], 2) ?></strong>
                        (<?= htmlspecialchars($pay["PaymentMethod"]) ?> | <?= htmlspecialchars($pay["Status"]) ?>)
                    </div>
                    <p style="margin:6px 0 0;">
                        <strong>Ref:</strong> <?= htmlspecialchars($pay["TransactionReference"]) ?>
                        | <strong>Paid At:</strong> <?= htmlspecialchars($pay["PaidAt"] ?? "Pending") ?>
                    </p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No payment records found yet.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>