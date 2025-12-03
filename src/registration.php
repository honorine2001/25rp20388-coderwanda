<?php
// src/registration.php
require 'connection.php';

if (isset($_POST['register_btn'])) {
    $fname = $conn->real_escape_string($_POST['fname']);
    $lname = $conn->real_escape_string($_POST['lname']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $email = $conn->real_escape_string($_POST['email']);
    $password_plain = $_POST['password'];

    // Securely hash the password
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

    $sql = "INSERT INTO tbl_users (user_firstname, user_lastname, user_gender, user_email, user_password)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $fname, $lname, $gender, $email, $password_hashed);

    if ($stmt->execute()) {
        echo "<h2>Registration successful!</h2>";
    } else {
        echo "<h2>Error: " . htmlspecialchars($stmt->error) . "</h2>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h2>Register</h2>
  <form action="registration.php" method="POST">
    First Name: <input type="text" name="fname" required><br>
    Last Name: <input type="text" name="lname" required><br>
    Gender: 
      <select name="gender" required>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit" name="register_btn">Register</button>
  </form>
</body>
</html>
