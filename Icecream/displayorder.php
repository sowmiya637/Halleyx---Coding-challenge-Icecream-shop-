<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "ice_db";

$connection = new mysqli($servername, $username, $password, $database);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$sql = "SELECT * FROM payment ORDER BY Bill_No DESC";
$result = $connection->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ordered List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #ffc0cb;
    }
    .container {
      margin-top: 40px;
    }
    .table-container {
      background-color: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .header {
      margin-bottom: 20px;
    }
    .table-pink {
  background-color: #ffc0cb;
}

.table-pink th {
  background-color: #ffb6c1; /* Slightly darker for headers */
  color: black;
}

.table-pink td {
  background-color: #ffe6eb; /* Light variant for cells */
}
  </style>
</head>
<body>

<div class="container">
  <div class="table-container">
    <h3 class="text-center header">🍨 Ordered List</h3>

    <table class="table table-bordered table-hover">
       <table class="table table-bordered table-hover table-pink">
      <thead class="table-dark">
        <tr>
          <th>Bill No</th>
          <th>Product Name</th>
          <th>Quantity</th>
          <th>Price (₹)</th>
          <th>Total (₹)</th>
          <th>Customer Name</th>
          <th>Address</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['Bill_No']}</td>
                        <td>{$row['Product_Name']}</td>
                        <td>{$row['Quantity']}</td>
                        <td>{$row['Price']}</td>
                        <td>{$row['Total']}</td>
                        <td>{$row['Customer_Name']}</td>
                        <td>{$row['Address']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>No orders found.</td></tr>";
        }
        ?>
      </tbody>
    </table>

     <div class="text-center mt-3">
  <a class="btn btn-primary" href="/ICECREAM/home.php?id=10"> Back to Home</a>
</div>

  </div>
</div>

</body>
</html>
