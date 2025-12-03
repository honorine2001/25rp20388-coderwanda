<!-- src/registration.php -->
<?php
// registration logic will be added later (Step 11)
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - ShareRide</title>
</head>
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
