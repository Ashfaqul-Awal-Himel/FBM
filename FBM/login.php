<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $u = $res->fetch_assoc();

        if (password_verify($password, $u['password'])) {
            $_SESSION['user'] = $u['username'];
            $_SESSION['role'] = $u['role'];

            // optional activity log
            if ($conn->query("SHOW TABLES LIKE 'activity_log'")->num_rows) {
                $stmt2 = $conn->prepare(
                    "INSERT INTO activity_log (user, action) VALUES (?, 'Logged in')"
                );
                $stmt2->bind_param("s", $u['username']);
                $stmt2->execute();
            }

            header("Location: index.php");
            exit();
        } else {
            $error = "❌ Invalid password";
        }
    } else {
        $error = "❌ User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>🔐 Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php if ($error): ?>
        <p class="message"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
</div>

</body>
</html>
