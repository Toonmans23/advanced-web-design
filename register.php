<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Student</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Register Student</h2>

    <?php
    // Display session message (server-side, NOT a cookie)
    if (isset($_SESSION['msg'])) {
        echo '<p class="msg">' . $_SESSION['msg'] . '</p>';
        unset($_SESSION['msg']);
    }
    ?>

    <form action="save.php" method="POST">
      <input type="text"   name="full_name" placeholder="Full Name"   required>
      <input type="email"  name="email"     placeholder="Email"        required>
      <input type="text"   name="course"    placeholder="Course"       required>
      <button type="submit">Register</button>
    </form>

    <a href="index.php">← View All Students</a>
  </div>
</body>
</html>