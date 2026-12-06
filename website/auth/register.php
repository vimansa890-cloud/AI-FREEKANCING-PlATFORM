<?php
session_start();
require_once "../config/db.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $role = $_POST["role"]; // 'Freelancer' or 'Client'

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($role)) {
        $error = "Please fill in all required fields.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $status = "Active";
        $verified = 1;

        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare(
                "INSERT INTO useraccount (Email, PasswordHash, FirstName, LastName, PhoneNumber, AccountStatus, EmailVerified, CreatedAt)
                 VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
            );
            $stmt->bind_param("ssssssi", $email, $hashed, $first_name, $last_name, $phone, $status, $verified);
            $stmt->execute();
            $new_user_id = $conn->insert_id;
            $stmt->close();

            if ($role === "Freelancer") {
                $title = "AI Specialist";
                $exp = 0;
                $avail = 1;
                $fStmt = $conn->prepare(
                    "INSERT INTO freelancer (UserID, ProfessionalTitle, Biography, YearsOfExperience, IsAvailable, CreatedAt)
                     VALUES (?, ?, '', ?, ?, NOW())"
                );
                $fStmt->bind_param("isii", $new_user_id, $title, $exp, $avail);
                $fStmt->execute();
                $fStmt->close();
            } else {
                $ctype = "Individual";
                $cStmt = $conn->prepare(
                    "INSERT INTO client (UserID, ClientType, CreatedAt) VALUES (?, ?, NOW())"
                );
                $cStmt->bind_param("is", $new_user_id, $ctype);
                $cStmt->execute();
                $cStmt->close();
            }

            $conn->commit();
            $message = "Registration successful! You can now log in.";
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Registration failed: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - AI Freelancing Platform</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="login.php">Login</a>
    </div>
</div>

<div class="card form-box">
    <h2>Create an Account</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <form method="POST">
        <label>First Name</label>
        <input type="text" name="first_name" required>

        <label>Last Name</label>
        <input type="text" name="last_name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="text" name="phone" placeholder="e.g., 0771234567">

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Account Role</label>
        <select name="role" required>
            <option value="Freelancer">Freelancer (AI Specialist)</option>
            <option value="Client">Client / Organization</option>
        </select>

        <button type="submit">Register</button>
    </form>
</div>
</body>
</html>