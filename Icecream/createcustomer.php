<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Createcustomer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: Arial;
      background-image: url('/ICECREAM/images/logo7.jpg'); /* Change path as needed */
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      min-height: 100vh;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4 shadow">
        <h3 class="text-center mb-4">Customer Registration</h3>
        <form id="registerForm" method="POST" onsubmit="return validateRegister();">
          <div class="mb-3">
            <label>First Name</label>
            <input type="text" class="form-control" id="registerFirstName" name="First_name" required />
          </div>
          <div class="mb-3">
            <label>Last Name</label>
            <input type="text" class="form-control" id="registerLastName" name="Last_name" required />
          </div>
          <div class="mb-3">
            <label>Email address</label>
            <input type="email" class="form-control" id="registerEmail" name="Email" required />
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control" id="registerPassword" name="Password" required />
          </div>
          <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" class="form-control" id="confirmPassword" required />
          </div>
          <button type="submit" name="submit" class="btn btn-primary w-100">Register</button>
        </form>
        <!-- <p class="mt-3 text-center">Already have an account? <a href="signin.php">Login</a></p> -->
      </div>
    </div>
  </div>
</div>

<script>
  function validateEmail(email) {
    const pattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    return pattern.test(email);
  }

  function validateRegister() {
    const fname = document.getElementById("registerFirstName").value.trim();
    const lname = document.getElementById("registerLastName").value.trim();
    const email = document.getElementById("registerEmail").value.trim();
    const password = document.getElementById("registerPassword").value.trim();
    const confirmPassword = document.getElementById("confirmPassword").value.trim();

    if (fname.length < 2 || lname.length < 1) {
      alert("Please enter a valid name.");
      return false;
    }

    if (!validateEmail(email)) {
      alert("Email must end with @gmail.com.");
      return false;
    }

    if (password.length < 6) {
      alert("Password must be at least 6 characters long.");
      return false;
    }

    if (password !== confirmPassword) {
      alert("Passwords do not match.");
      return false;
    }

    return true;
  }
</script>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $servername = "localhost";
  $username = "root";
  $password = "";
  $database = "ICE_DB";

  $conn = new mysqli($servername, $username, $password, $database);
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $fname = $_POST['First_name'];
  $lname = $_POST['Last_name'];
  $email = $_POST['Email'];
  $pass = $_POST['Password'];

  $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

  $stmt = $conn->prepare("INSERT INTO login (First_name, Last_name, Email, Password, role) VALUES (?, ?, ?, ?, 'customer')");
  $stmt->bind_param("ssss", $fname, $lname, $email, $hashedPass);

  if ($stmt->execute()) {
    echo "<script>alert('Registration Successful!'); window.location.href='customer.php';</script>";
  } else {
    echo "<script>alert('Registration failed! Email may already exist.');</script>";
  }

  $stmt->close();
  $conn->close();
}
?>

</body>
</html>
