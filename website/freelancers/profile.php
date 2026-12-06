<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$uid = (int) $_SESSION["user_id"];
$message = "";
$error = "";

// Ensure logged-in user has a FreelancerID
$freelancer_id = $_SESSION["freelancer_id"] ?? null;
if (!$freelancer_id) {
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

// Handle Profile Details Update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_profile"])) {
    $title = trim($_POST["professional_title"]);
    $bio = trim($_POST["biography"]);
    $exp = (int) $_POST["years_of_experience"];
    $portfolio = trim($_POST["portfolio_url"]);
    $portfolio = $portfolio === "" ? null : $portfolio;
    $is_available = isset($_POST["is_available"]) ? 1 : 0;

    if (empty($title) || $exp < 0) {
        $error = "Please enter a valid professional title and years of experience.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE freelancer
             SET ProfessionalTitle = ?, Biography = ?, YearsOfExperience = ?, PortfolioURL = ?, IsAvailable = ?, UpdatedAt = NOW()
             WHERE FreelancerID = ?"
        );
        $stmt->bind_param("ssisii", $title, $bio, $exp, $portfolio, $is_available, $freelancer_id);
        if ($stmt->execute()) {
            $message = "Freelancer profile updated successfully!";
        } else {
            $error = "Failed to update profile: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle Add / Update AI Skill
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_skill"])) {
    $skill_id = (int) $_POST["skill_id"];
    $proficiency = trim($_POST["proficiency_level"]);
    $skill_exp = (int) $_POST["skill_experience"];

    if ($skill_id <= 0 || empty($proficiency) || $skill_exp < 0) {
        $error = "Please select a valid AI skill and proficiency details.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO freelancerskill (FreelancerID, SkillID, ProficiencyLevel, YearsOfExperience, AddedAt)
             VALUES (?, ?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE ProficiencyLevel = VALUES(ProficiencyLevel), YearsOfExperience = VALUES(YearsOfExperience)"
        );
        $stmt->bind_param("iisi", $freelancer_id, $skill_id, $proficiency, $skill_exp);
        if ($stmt->execute()) {
            $message = "AI skill saved to your profile!";
        } else {
            $error = "Failed to save skill: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle Remove Skill
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["remove_skill_id"])) {
    $rem_skill_id = (int) $_POST["remove_skill_id"];
    $del = $conn->prepare("DELETE FROM freelancerskill WHERE FreelancerID = ? AND SkillID = ?");
    $del->bind_param("ii", $freelancer_id, $rem_skill_id);
    if ($del->execute()) {
        $message = "Skill removed from your profile.";
    }
    $del->close();
}

// Fetch current Freelancer Profile + UserAccount info
$profStmt = $conn->prepare(
    "SELECT f.ProfessionalTitle, f.Biography, f.YearsOfExperience, f.PortfolioURL, f.IsAvailable,
            u.FirstName, u.LastName, u.Email, u.PhoneNumber
     FROM freelancer f
     JOIN useraccount u ON f.UserID = u.UserID
     WHERE f.FreelancerID = ?"
);
$profStmt->bind_param("i", $freelancer_id);
$profStmt->execute();
$profile = $profStmt->get_result()->fetch_assoc();
$profStmt->close();

// Fetch all active AI Skills
$allSkills = $conn->query("SELECT SkillID, SkillName FROM aiskill WHERE IsActive = 1 ORDER BY SkillName ASC");

// Fetch Freelancer's current AI Skills
$mySkillsStmt = $conn->prepare(
    "SELECT fs.SkillID, s.SkillName, fs.ProficiencyLevel, fs.YearsOfExperience
     FROM freelancerskill fs
     JOIN aiskill s ON fs.SkillID = s.SkillID
     WHERE fs.FreelancerID = ?
     ORDER BY s.SkillName ASC"
);
$mySkillsStmt->bind_param("i", $freelancer_id);
$mySkillsStmt->execute();
$mySkills = $mySkillsStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Freelancer Profile - AI Freelance Hub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="../projects/view_projects.php">Browse Projects</a>
        <a href="../proposals/manage_proposals.php">Proposals</a>
        <a href="profile.php">My Profile</a>
        <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION["full_name"]) ?>)</a>
    </div>
</div>

<div class="container">
    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <!-- Profile Details Card -->
    <div class="card form-box" style="max-width: 700px;">
        <h2>Freelancer Profile — <?= htmlspecialchars($profile["FirstName"] . " " . $profile["LastName"]) ?></h2>
        <p><strong>Email:</strong> <?= htmlspecialchars($profile["Email"]) ?> | <strong>Phone:</strong> <?= htmlspecialchars($profile["PhoneNumber"] ?? "N/A") ?></p>

        <form method="POST">
            <input type="hidden" name="update_profile" value="1">

            <label>Professional Title</label>
            <input type="text" name="professional_title" value="<?= htmlspecialchars($profile["ProfessionalTitle"]) ?>" placeholder="e.g., Machine Learning Engineer" required>

            <label>Years of Experience</label>
            <input type="number" name="years_of_experience" min="0" value="<?= (int)$profile["YearsOfExperience"] ?>" required>

            <label>Portfolio URL (Optional)</label>
            <input type="url" name="portfolio_url" value="<?= htmlspecialchars($profile["PortfolioURL"] ?? "") ?>" placeholder="https://yourportfolio.com">

            <label>Biography & AI Expertise</label>
            <textarea name="biography" rows="4" placeholder="Describe your AI background, projects, and tools..."><?= htmlspecialchars($profile["Biography"] ?? "") ?></textarea>

            <label style="display:flex; align-items:center; gap:8px; margin-bottom:15px;">
                <input type="checkbox" name="is_available" value="1" <?= ((int)$profile["IsAvailable"] === 1) ? "checked" : "" ?> style="width:auto; margin:0;">
                Available for new AI projects
            </label>

            <button type="submit">Save Profile</button>
        </form>
    </div>

    <!-- AI Skills Card -->
    <div class="card form-box" style="max-width: 700px;">
        <h3>My AI Skills</h3>

        <form method="POST" style="margin-bottom: 20px;">
            <input type="hidden" name="add_skill" value="1">

            <label>Select AI Skill</label>
            <select name="skill_id" required>
                <option value="">-- Choose an AI Skill --</option>
                <?php if ($allSkills): ?>
                    <?php while ($sk = $allSkills->fetch_assoc()): ?>
                        <option value="<?= (int)$sk["SkillID"] ?>"><?= htmlspecialchars($sk["SkillName"]) ?></option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>

            <label>Proficiency Level</label>
            <select name="proficiency_level" required>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
                <option value="Expert">Expert</option>
            </select>

            <label>Years of Experience in Skill</label>
            <input type="number" name="skill_experience" min="0" value="1" required>

            <button type="submit">Add / Update Skill</button>
        </form>

        <?php if ($mySkills && $mySkills->num_rows > 0): ?>
            <?php while ($ms = $mySkills->fetch_assoc()): ?>
                <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-top:1px solid #e5e7eb;">
                    <div>
                        <strong><?= htmlspecialchars($ms["SkillName"]) ?></strong> —
                        <?= htmlspecialchars($ms["ProficiencyLevel"]) ?> (<?= (int)$ms["YearsOfExperience"] ?> yrs)
                    </div>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="remove_skill_id" value="<?= (int)$ms["SkillID"] ?>">
                        <button type="submit" style="background:#dc2626; width:auto; padding:6px 12px;">Remove</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No AI skills added yet.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>