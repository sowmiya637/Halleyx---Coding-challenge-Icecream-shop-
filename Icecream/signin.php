<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "ice_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$emailErr = $passwordErr = $error = $success = "";
$Email= "";
$Password= "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $Email = trim($_POST['Email']);
  $Password = $_POST['Password'];

  // Fetch user by email
  $sql = "SELECT * FROM login WHERE Email='$Email'";
  $res = $conn->query($sql);
  // echo "hi";
  // echo "$sql";
  // echo "hiiii";

  if ($res->num_rows == 1) {
    $row = $res->fetch_assoc();

    // Blocked check
    if ($row['is_blocked']) {
      $error = "Your account has been blocked.";
    } else {
      $Role = $row['Role'];
      $Email = $row['Email'];
      $Password = $row['Password'];
      $id = $row['ID'];

      // echo "hii";
      // echo "$Email";
      // echo "$Password";

      // Validation only if customer
      if ($Role == 'NULL' && !preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $Email)) {
        $emailErr = "Customers must use a @gmail.com email.";
      }

      // Password check
      if (empty($emailErr)) {
        if ($Password == $row['Password']) {
          
          //  $_SESSION['user_id'] = $row['id'];
          // $_SESSION['role'] = $row['role'];

          $success = "Login successful! Redirecting...";
          echo "<script>
            setTimeout(function() {
              window.location.href = '" . ($Role == 'Admin' ? 'home.php?id='.$id : 'productbrowse.php?id='.$id) . "';
            }, 2000);
          </script>";
        } else {
          $error = "Incorrect password!";
        }
      }
    }
  } else {
    $error = "User not found!";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <style>
    
    body {
  font-family: Arial;
  background-image: url('/ICECREAM/images/logo7.jpg'); /* Update the path to your image */
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;
  min-height: 100vh;
}

    .login-box {
      width: 360px;
      margin: 80px auto;
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    h2 { text-align: center; }
    .error { color: red; font-size: 14px; margin-bottom: 10px; }
    .success { color: green; font-size: 14px; margin-bottom: 10px; }
    input[type="email"], input[type="password"] {
      width: 100%; padding: 10px; margin-top: 10px;
      border: 1px solid #ccc; border-radius: 5px;
    }
    input[type="submit"] {
      width: 100%; padding: 10px; background: #ff6699;
      color: white; border: none; margin-top: 20px;
      border-radius: 5px; cursor: pointer;
    }
    input[type="submit"]:hover { background: #ff3366; }
  </style>

  <script>
    function validateForm() {
      let email = document.forms["loginForm"]["email"].value;
      let password = document.forms["loginForm"]["password"].value;

      const adminEmail = "admin@example.com";
      const emailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

      if (email !== adminEmail && !emailPattern.test(email)) {
        alert("Customer email must end with @gmail.com");
        return false;
      }

      if (password.length < 6) {
        alert("Password must be at least 6 characters.");
        return false;
      }

      return true;
    }
  </script>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>

    <?php
      if (!empty($success)) echo "<p class='success'>$success</p>";
      if (!empty($error)) echo "<p class='error'>$error</p>";
    ?>

    <form method="POST" name="loginForm" onsubmit="return validateForm()">
      <input type="Email" name="Email" placeholder="Enter Email" required />
      <?php if ($emailErr) echo "<p class='error'>$emailErr</p>"; ?>

      <input type="Password" name="Password" placeholder="Enter Password" required />
      <?php if ($passwordErr) echo "<p class='error'>$passwordErr</p>"; ?>

      <input type="submit" value="Login" />
    </form>
    <!-- <p style="text-align:center;margin-top:15px;">
      <a href="register.html">Don't have an account? Register</a>
    </p> -->
    <p style="text-align:center; margin-top:15px;">
  <a href="register.html" style="color:#ff6699;">Don't have an account? Register</a>
</p>

  </div>
</body>
</html>