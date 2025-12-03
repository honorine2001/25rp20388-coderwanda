<?php
// src/login.php
require 'connection.php';
session_start();

if (isset($_POST['login_btn'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password_plain = $_POST['password'];

    $sql = "SELECT user_id, user_firstname, user_password FROM tbl_users WHERE user_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password_plain, $user['user_password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['user_firstname'];
            echo "<h2>Login Successful! Welcome, " . htmlspecialchars($user['user_firstname']) . ".</h2>";
        } else {
            echo "<h2>Invalid credentials</h2>";
        }
    } else {
        echo "<h2>Invalid credentials</h2>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h2>Login</h2>
  <form action="login.php" method="POST">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit" name="login_btn">Login</button>
  </form>
</body>
</html>
