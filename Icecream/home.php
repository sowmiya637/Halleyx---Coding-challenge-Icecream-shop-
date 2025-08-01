<?php
session_start();
$authenticated=true;
if ($_SERVER['REQUEST_METHOD'] == 'GET') { 
$id = $_GET["id"];
// echo "$id";exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Frosty Delights</title>
  <link rel="icon" href="images/logo6.jpeg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    /* body {
      background-color:  #d2a9ccff;
      font-family: 'Segoe UI', sans-serif;
    } */
      body {
  font-family: Arial;
  background-image: url('/ICECREAM/images/logo7.jpg'); /* Update the path to your image */
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;
  min-height: 100vh;
}
    .hidden { display: none; }
    .admin-header, .customer-header {
      background-color: #d63384;
      color: white;
      padding: 20px;
      border-radius: 8px 8px 0 0;
      text-align: center;
    }
    .stat-card, .product-card {
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .nav-link {
      color: #9e0752a7 !important;
      font-weight: 500;
    }
    .nav-link:hover {
      text-decoration: underline;
    }
    .badge {
      font-size: 0.9rem;
    }
    .center-nav {
  width: 100%;
  display: flex;
  justify-content: center;
}

  </style>
</head>
<?php if (!$authenticated) { 
    $id = $_GET["id"];?>
  <div class="text-center my-4">
    <a href="/ICECREAM/productbrowse.php?id=<?= $id ?>" class="btn btn-lg btn-primary">Order Now</a>
  </div>
<?php } ?>

<body>

<!--bootstrap navbar-->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="/home.php">
     
    <img src="images/logo6.jpeg" width="50" height="50" class="d-inline-block align-top" alt="">DREAMY ICECREAM</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="home.php">Home</a>
        </li> -->
        
        
        
      </ul>
      <?php
      if ($authenticated){
$id = $_GET["id"];
        ?>
      
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Admin
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="product.php">Product</a></li>
            <li><a class="dropdown-item" href="customer.php">Customer</a></li>
            <li><a class="dropdown-item" href="/ICECREAM/productbrowse.php?id=<?= $id ?>">Order</a></li>
             <li><a class="dropdown-item" href="/ICECREAM/displayorder.php">Display Order</a></li>
             <li><a class="dropdown-item" href="/ICECREAM/settings.php">Customer Portal Settings</a></li>
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            <li><hr class="dropdown-divider"></li>
           
          </ul>
        </li>
  </ul>
  <?php
      } else {
        ?>

      
  <!-- <ul class="navbar-nav center-nav">
     <li class="nav-item">
      <a href="/register.php" class="btn btn-outline-primary me-2">Register</a>
  </li>
   <li class="nav-item">
      <a href="/login.php" class="btn btn-primary me-2">Login</a>
  </li> 
    <li class="nav-item">
      <a href="/ICECREAM/productbrowse.php" class="btn btn-primary me-2">Order</a>
  </li>  
  
      </ul> -->
      <?php } ?>
      
    </div>
  </div>
      </nav>
      <div class="container my-5">
  <div class="row align-items-center stat-card p-4">
    <div class="col-md-6">
      <!-- <img src="images/logo3.jpg" alt="Ice Cream Delight" class="img-fluid rounded-4 shadow-sm" /> -->
       <img src="images/logo3.jpg" alt="Ice Cream Delight" 
     class="img-fluid rounded-4 shadow-sm w-100" />



    </div>
    <div class="col-md-6">
      <h2 class="text-danger">Welcome to Frosty Delights🍦</h2>
      <p class="lead text-muted fw-bold">
        Discover our delightful range of handcrafted ice creams made with real fruits, rich chocolate, and
         love! Whether you're a fan of classic vanilla or daring with double fudge brownie, we've got your cravings covered.
      </p>
     
    </div>
  </div>
</div>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
      </body>
      </html>