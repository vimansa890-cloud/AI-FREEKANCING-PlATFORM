<?php
session_start();
require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT u.UserID, u.FirstName, u.LastName, u.PasswordHash,
                c.ClientID, f.FreelancerID
         FROM useraccount u
         LEFT JOIN client c ON u.UserID = c.UserID
         LEFT JOIN freelancer f ON u.UserID = f.UserID
         WHERE u.Email = ?"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $validPass = password_verify($password, $row["PasswordHash"]) || $password === $row["PasswordHash"];
        if ($validPass) {
            $_SESSION["user_id"] = (int) $row["UserID"];
            $_SESSION["full_name"] = $row["FirstName"] . " " . $row["LastName"];
            $_SESSION["client_id"] = $row["ClientID"] ? (int) $row["ClientID"] : null;
            $_SESSION["freelancer_id"] = $row["FreelancerID"] ? (int) $row["FreelancerID"] : null;
            $_SESSION["role"] = $row["ClientID"] ? "Client" : "Freelancer";
            header("Location: ../index.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - AI Freelancing Platform</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar">
    <div><strong>AI Freelance Hub</strong></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="register.php">Register</a>
    </div>
</div>

<div class="card form-box">
    <h2>Login</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>