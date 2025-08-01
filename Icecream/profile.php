
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "ice_db";

$connection = new mysqli($servername, $username, $password, $database);

    $firstname = "";
    $lastname = "";
    $email = "" ;
    $password = "";
    $ID = "";

$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {  
    if (!isset($_GET["id"])) {
        header("location:/ICECREAM/productbrowse.php");
        exit;
    }

    $id = $_GET["id"];
    $sql = "SELECT * FROM login WHERE ID=$id";
    $result = $connection->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) {
        header("location:/ICECREAM/productbrowse.php");
        exit;
    }

    $firstname = $row["First_name"];
    $lastname = $row["Last_name"];
    $email = $row["Email"];
    $password = $row["Password"];

    
} else {
    $ID = $_POST["id"];
    $First_name = $_POST["First_name"];
    $Last_name = $_POST["Last_name"];
    $Email = $_POST["Email"];
    $Password = $_POST["Password"];
   

    if (empty($First_name) || empty($Last_name) || empty($Email) || empty($Password) ) {
        $errorMessage = "All the fields are required";
    } else {
   

        $sql = "UPDATE login SET First_name='$First_name', Last_name='$Last_name', Email='$Email', Password='$Password' WHERE ID=$ID";
        // print_r($sql);
        // exit;
        
        if ($connection->query($sql) === TRUE) {
            $successMessage = "Customer updated successfully!";
            header("Location: /ICECREAM/productbrowse.php?id=$ID");
            exit;
        } else {
            $errorMessage = "Error updating: " . $connection->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profile</title>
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
              <h3 class="text-center mb-4">Profile</h3>
              <form id="registerForm" method="POST" onsubmit="return validateRegister();">
                  <input type="hidden" name="id" value="<?= $id ?>">
          <div class="mb-3">
            <label>First Name</label>
            <input type="text" class="form-control" id="registerFirstName" name="First_name" value="<?= $firstname ?>" required />
          </div>
          <div class="mb-3">
            <label>Last Name</label>
            <input type="text" class="form-control" id="registerLastName" name="Last_name" value="<?= $lastname ?>" required />
          </div>
          <div class="mb-3">
            <label>Email address</label>
            <input type="email" class="form-control" id="registerEmail" name="Email" value="<?= $email ?>" required />
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control" id="registerPassword" name="Password" value="<?= $password ?>" required />
          </div>
          <button type="submit" name="submit" class="btn btn-primary w-100">Change Details</button>
        </form>
        <!-- <p class="mt-3 text-center">Already have an account? <a href="signin.php">Login</a></p> -->
      </div>
    </div>
  </div>
</div>

<script>
  function validateEmail(email) {
    const pattern = /^[a-zA-Z0-9._%+-]+@(gmail\.com|example\.com)$/;
    return pattern.test(email);
  }

  function validateRegister() {
    const fname = document.getElementById("registerFirstName").value.trim();
    const lname = document.getElementById("registerLastName").value.trim();
    const email = document.getElementById("registerEmail").value.trim();
    const password = document.getElementById("registerPassword").value.trim();
    // const confirmPassword = document.getElementById("confirmPassword").value.trim();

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

    // if (password !== confirmPassword) {
    //   alert("Passwords do not match.");
    //   return false;
    // }

    return true;
  }
</script>


</body>
</html>