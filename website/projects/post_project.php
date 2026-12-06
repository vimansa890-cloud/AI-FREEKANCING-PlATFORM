<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $client_id = (int) $_SESSION["user_id"];
    $title = trim($_POST["title"]);
    $category = trim($_POST["category"]);
    $budget = (float) $_POST["budget"];
    $deadline = $_POST["deadline"];
    $description = trim($_POST["description"]);

    if (empty($title) || empty($category) || $budget <= 0 || empty($deadline) || empty($description)) {
        $error = "Please fill in all fields with valid values.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO projects (client_id, title, ai_category, budget, deadline, description, status) VALUES (?, ?, ?, ?, ?, ?, 'Open')"
        );
        $stmt->bind_param("issdss", $client_id, $title, $category, $budget, $deadline, $description);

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
        <input type="text" name="title" placeholder="e.g., Customer Support RAG Chatbot" required>

        <label>AI Category</label>
        <select name="category" required>
            <option value="Machine Learning">Machine Learning</option>
            <option value="Natural Language Processing (NLP)">Natural Language Processing (NLP)</option>
            <option value="Computer Vision">Computer Vision</option>
            <option value="Generative AI & LLMs">Generative AI & LLMs</option>
            <option value="Data Analytics & Forecasting">Data Analytics & Forecasting</option>
        </select>

        <label>Budget (USD)</label>
        <input type="number" name="budget" step="0.01" min="1" placeholder="e.g., 1500.00" required>

        <label>Target Deadline</label>
        <input type="date" name="deadline" required>

        <label>Project Requirements & Description</label>
        <textarea name="description" rows="4" placeholder="Describe deliverables, datasets, model requirements, etc." required></textarea>

        <button type="submit">Publish Project</button>
    </form>
</div>
</body>
</html>