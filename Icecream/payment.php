<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "ice_db";

$connection = new mysqli($servername, $username, $password, $database);

$Flavours = "";
$Price = "";
$Stock = "";
$ID = "";

$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (!isset($_GET["ID"])) {
        header("location:/ICECREAM/orderconfirm.php");
        exit;
    }
    
    $id = $_GET["ID"];
    $cus_id = $_GET["id"];
    // echo "hi";
    // echo "$id";
    $sql = "SELECT * FROM product WHERE id = $id";

    $result = $connection->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) {
        $cus_id = $_GET["id"];
        header("location:/ICECREAM/orderconfirm.php?id=$cus_id");
        exit;
    }

    $Flavours = $row["Flavours"];
    $Price = $row["Price"];
    $Stock = $row["Stock"];
    // echo "$Flavours";
    // echo "$Price";
    // echo "$Stock";
    
} else {
    $Bill_No = $_POST["Bill_No"];
    $Product_Name = $_POST["Product_Name"];
    $Price = $_POST["Price"];
    $Quantity = $_POST["Quantity"];
    $Total = $_POST["Total"];
       $Address = $_POST["Address"];
       $Customer_Name = $_POST["Customer_Name"];
   

    if (empty($Product_Name) || empty($Price) || empty($Quantity) || empty($Total) || empty($Address) || empty($Customer_Name) ) {
        $errorMessage = "All the fields are required";
    } else {
   

        $sql = "INSERT INTO payment (Bill_No, Product_Name, Quantity, Price, Total, Customer_Name, Address)
        VALUES ('$Bill_No', '$Product_Name', $Quantity, $Price, $Total, '$Customer_Name', '$Address')";

        // print_r($sql);
        // exit;
        
        if ($connection->query($sql) === TRUE) {
            $cus_id = $_GET["id"];
            $successMessage = "Customer updated successfully!";
            header("Location: /ICECREAM/orderconfirm.php?id=$cus_id");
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
  <meta charset="UTF-8">
  <title>Ice Cream Billing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #ffc0cb;
    }
    .payment-form {
      max-width: 600px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .form-header {
      margin-bottom: 25px;
      font-weight: bold;
      text-align: center;
    }
    
  </style>
   
</head>
<body>

<div class="payment-form">
  <div class="form-header">🍦 Ice Cream Payment</div>

  <?php if ($successMessage): ?>
    <div class="alert alert-success text-center"><?= $successMessage ?></div>
  <?php endif; ?>

  <form method="POST" oninput="updateTotal()">
    <input type="hidden" name="Bill_No" value="<?= $billNo ?>">

    <div class="mb-3">
      <label class="form-label">Product Name</label>
      <input type="text" name="Product_Name" class="form-control" value="<?= $Flavours ?>" required readonly>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Quantity</label>
        <input type="number" name="Quantity" id="quantity" class="form-control" min="1" value="1" required >
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Price (₹)</label>
        <input type="number" name="Price" id="price" class="form-control" min="0" value="<?= $Price ?>" required readonly>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Total (₹)</label>
      <input type="text" name="Total" id="total" class="form-control" readonly >
    </div>

    <div class="mb-3">
      <label class="form-label">Customer Name</label>
      <input type="text" name="Customer_Name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Delivery Address</label>
      <textarea name="Address" rows="3" class="form-control" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary w-100">Confirm & Pay</button>
  </form>
</div>

<script>
function updateTotal() {
  const qty = parseInt(document.getElementById("quantity").value) || 0;
  const price = parseFloat(document.getElementById("price").value) || 0;
  const total = qty * price;
  document.getElementById("total").value = total.toFixed(2);
}
</script>

</body>
</html>