<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$uid = (int) $_SESSION["user_id"];
$freelancer_id = $_SESSION["freelancer_id"] ?? null;
$message = "";
$error = "";

// Handle Add New AI Service
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_service"])) {
    $skill_id = (int) $_POST["skill_id"];
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $base_price = (float) $_POST["base_price"];
    $delivery_days = (int) $_POST["delivery_days"];

    // Ensure freelancer record exists if user creates a service
    if (!$freelancer_id) {
        $chkF = $conn->prepare("SELECT FreelancerID FROM freelancer WHERE UserID = ?");
        $chkF->bind_param("i", $uid);
        $chkF->execute();
        $fRow = $chkF->get_result()->fetch_assoc();
        $chkF->close();

        if ($fRow) {
            $freelancer_id = (int) $fRow["FreelancerID"];
        } else {
            $insF = $conn->prepare(
                "INSERT INTO freelancer (UserID, ProfessionalTitle, Biography, YearsOfExperience, IsAvailable, CreatedAt)
                 VALUES (?, 'AI Specialist', '', 0, 1, NOW())"
            );
            $insF->bind_param("i", $uid);
            $insF->execute();
            $freelancer_id = (int) $conn->insert_id;
            $insF->close();
        }
        $_SESSION["freelancer_id"] = $freelancer_id;
    }

    if ($skill_id <= 0 || empty($title) || empty($description) || $base_price <= 0 || $delivery_days <= 0) {
        $error = "Please fill in all service fields with valid values.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO aiservice (FreelancerID, SkillID, Title, Description, BasePrice, DeliveryDays, IsActive, CreatedAt)
             VALUES (?, ?, ?, ?, ?, ?, 1, NOW())"
        );
        $stmt->bind_param("iissdi", $freelancer_id, $skill_id, $title, $description, $base_price, $delivery_days);
        if ($stmt->execute()) {
            $message = "AI Service published successfully!";
        } else {
            $error = "Failed to publish service: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch active AI skills for dropdown
$skills = $conn->query("SELECT SkillID, SkillName FROM aiskill WHERE IsActive = 1 ORDER BY SkillName ASC");

// Fetch active AI services
$servicesQuery = "
    SELECT s.ServiceID, s.Title, s.Description, s.BasePrice, s.DeliveryDays, s.CreatedAt,
           sk.SkillName, f.ProfessionalTitle, u.FirstName, u.LastName
    FROM aiservice s
    JOIN aiskill sk ON s.SkillID = sk.SkillID
    JOIN freelancer f ON s.FreelancerID = f.FreelancerID
    JOIN useraccount u ON f.UserID = u.UserID
    WHERE s.IsActive = 1
    ORDER BY s.ServiceID DESC
";
$services = $conn->query($servicesQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Services - AI Freelance Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="../projects/view_projects.php">Browse Projects</a>
        <a href="manage_services.php">AI Services</a>
        <a href="../proposals/manage_proposals.php">Proposals</a>
        <a href="../assignments/manage_assignments.php">Assignments</a>
        <a href="../reviews/manage_reviews.php">Reviews</a>
        <a href="../payments/manage_payments.php">Payments</a>
        <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
    </div>
</div>

<div class="container">
    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <!-- Create AI Service Form -->
    <div class="card form-box" style="max-width: 650px;">
        <h2>List an AI Service</h2>
        <form method="POST">
            <input type="hidden" name="add_service" value="1">

            <label>AI Skill Category</label>
            <select name="skill_id" required>
                <option value="">-- Select AI Skill --</option>
                <?php if ($skills): ?>
                    <?php while ($sk = $skills->fetch_assoc()): ?>
                        <option value="<?= (int)$sk["SkillID"] ?>"><?= htmlspecialchars($sk["SkillName"]) ?></option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>

            <label>Service Title</label>
            <input type="text" name="title" placeholder="e.g., Custom RAG Chatbot & LLM Fine-Tuning" required>

            <label>Description</label>
            <textarea name="description" rows="4" placeholder="Describe deliverables, tech stack, and turnaround..." required></textarea>

            <label>Base Price</label>
            <input type="number" step="0.01" min="1" name="base_price" placeholder="e.g., 250.00" required>

            <label>Estimated Delivery (Days)</label>
            <input type="number" min="1" name="delivery_days" value="5" required>

            <button type="submit">Publish AI Service</button>
        </form>
    </div>

    <!-- Available AI Services -->
    <div class="card" style="max-width: 800px; margin: 20px auto;">
        <h2>Available AI Services</h2>
        <?php if ($services && $services->num_rows > 0): ?>
            <?php while ($srv = $services->fetch_assoc()): ?>
                <div class="card" style="margin-top:15px;">
                    <h3><?= htmlspecialchars($srv["Title"]) ?></h3>
                    <p>
                        <strong>Skill:</strong> <?= htmlspecialchars($srv["SkillName"]) ?> |
                        <strong>Price:</strong> <?= number_format((float)$srv["BasePrice"], 2) ?> |
                        <strong>Delivery:</strong> <?= (int)$srv["DeliveryDays"] ?> days
                    </p>
                    <p>
                        <strong>Provider:</strong> <?= htmlspecialchars($srv["FirstName"] . " " . $srv["LastName"]) ?>
                        (<?= htmlspecialchars($srv["ProfessionalTitle"] ?? "AI Specialist") ?>)
                    </p>
                    <p><?= nl2br(htmlspecialchars($srv["Description"])) ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No AI services listed yet.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>