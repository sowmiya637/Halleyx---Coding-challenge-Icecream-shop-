


<?php 
if ($_SERVER['REQUEST_METHOD'] == 'GET') { 
$id = $_GET["id"];
// echo "$id";exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Frosty Delights - Browse Ice Creams</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #ffc0cb;
    }
    .card img {
      height: 200px;
      object-fit: cover;
    }
    .navbar {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>


<!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">🍨 Frosty Delights</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
    <!-- <div class="text-center mt-4">
  <a href="frontpage.php" class="btn btn-primary me-3" style="width: 150px; height: 40px; line-height: 35px; font-size: 18px;">Back to Home</a>
  </div> -->
  <div class="text-center mt-4">
  <a href="profile.php?id=<?= $id?>" class="btn btn-primary" style="width: 150px; height: 40px; line-height: 35px; font-size: 18px;">My Profile</a>
</div>



  </nav>

  <!-- Product Grid -->
  <!-- <div class="container">
    <h2 class="text-center mb-4">Our Ice Creams</h2>
    <div class="row g-4">

    


       Product Card 1
      <div class="col-md-4">
        <div class="card shadow-sm">
          <img src="https://source.unsplash.com/400x300/?vanilla-icecream" class="card-img-top" alt="Vanilla">
          <div class="card-body">
            <!-- Product Grid -->
<div class="container">
  <h2 class="text-center mb-4">IceCream Craze</h2>
  

  <div class="row g-4">

    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "ICE_DB";

    $connection = new mysqli($servername, $username, $password, $database);

    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    

    $sql = "SELECT * FROM product";
    $result = $connection->query($sql);

    if (!$result) {
        die("Invalid query: " . $connection->error);
    }

    while ($row = $result->fetch_assoc()) {
        echo '
        <div class="col-md-4">
          <div class="card shadow-sm">
            <img src="images/logo1.jpg"  class="card-img-top" alt="' . htmlspecialchars($row["Flavours"]) . '">
            <div class="card-body">
              <h5 class="card-title">' . htmlspecialchars($row["Flavours"]) . '</h5>
              <p class="card-text">Price: ₹' . $row["Price"] . '</p>
              <p class="card-text">Stock: ' . $row["Stock"] . '</p>
              <a href="/ICECREAM/payment.php?ID=' . $row["ID"] . '&id=' . $id . '" class="btn btn-primary w-100">Buy Now</a>


            </div>
          </div>
        </div>';
    }

    $connection->close();
    ?>
  </div>
</div>

            
          </div>
        </div>
      </div>

       

      <!-- Add more products similarly -->

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>