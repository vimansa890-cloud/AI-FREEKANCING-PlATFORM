<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";
$error = "";

// Ensure logged-in user has a ClientID
$client_id = $_SESSION["client_id"] ?? null;
if (!$client_id) {
    $uid = (int) $_SESSION["user_id"];
    $chk = $conn->prepare("SELECT ClientID FROM client WHERE UserID = ?");
    $chk->bind_param("i", $uid);
    $chk->execute();
    $res = $chk->get_result()->fetch_assoc();
    $chk->close();

    if ($res) {
        $client_id = (int) $res["ClientID"];
    } else {
        $ctype = "Individual";
        $ins = $conn->prepare("INSERT INTO client (UserID, ClientType, CreatedAt) VALUES (?, ?, NOW())");
        $ins->bind_param("is", $uid, $ctype);
        $ins->execute();
        $client_id = (int) $conn->insert_id;
        $ins->close();
    }
    $_SESSION["client_id"] = $client_id;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $project_type = trim($_POST["project_type"]);
    $budget = (float) $_POST["budget"];
    $deadline = $_POST["deadline"];
    $description = trim($_POST["description"]);

    if (empty($title) || empty($project_type) || $budget <= 0 || empty($deadline) || empty($description)) {
        $error = "Please fill in all fields with valid values.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO project (ClientID, Title, Description, ProjectType, Budget, Deadline, Status, CreatedAt)
             VALUES (?, ?, ?, ?, ?, ?, 'Open', NOW())"
        );
        $stmt->bind_param("isssds", $client_id, $title, $description, $project_type, $budget, $deadline);

        if ($stmt->execute()) {
            $message = "Project posted successfully!";
        } else {
            $error = "Failed to post project: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post an AI Project - AI Freelance Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="view_projects.php">Browse Projects</a>
        <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
    </div>
</div>

<div class="card form-box">
    <h2>Post an AI Project</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <form method="POST">
        <label>Project Title</label>
        <input type="text" name="title" placeholder="e.g., Customer Support AI Chatbot" required>

        <label>Project / AI Type</label>
        <select name="project_type" required>
            <option value="AI Development">AI Development</option>
            <option value="Machine Learning">Machine Learning</option>
            <option value="Data Analysis">Data Analysis</option>
            <option value="Programming">Programming</option>
            <option value="UI UX Design">UI UX Design</option>
        </select>

        <label>Budget</label>
        <input type="number" name="budget" step="0.01" min="1" placeholder="e.g., 50000.00" required>

        <label>Target Deadline</label>
        <input type="date" name="deadline" required>

        <label>Project Requirements & Description</label>
        <textarea name="description" rows="4" required></textarea>

        <button type="submit">Publish Project</button>
    </form>
</div>
</body>
</html>