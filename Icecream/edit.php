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
        header("location:/ICECREAM/product.php");
        exit;
    }

    $id = $_GET["ID"];
    $sql = "SELECT * FROM product WHERE ID=$id";
    $result = $connection->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) {
        header("location:/ICECREAM/product.php");
        exit;
    }

    $Flavours = $row["Flavours"];
    $Price = $row["Price"];
    $Stock = $row["Stock"];
    
    
} else {
    $ID = $_POST["ID"];
    $Flavours = $_POST["Flavours"];
    $Price = $_POST["Price"];
    $Stock = $_POST["Stock"];
   

    if (empty($Flavours) || empty($Price) || empty($Stock) || empty($ID) ) {
        $errorMessage = "All the fields are required";
    } else {
   

        $sql = "UPDATE product SET Flavours='$Flavours', Price='$Price', Stock='$Stock' WHERE ID=$ID";
        // print_r($sql);
        // exit;
        
        if ($connection->query($sql) === TRUE) {
            $successMessage = "Customer updated successfully!";
            header("Location: /ICECREAM/product.php");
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
    <title>Edit Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color:  #ffc0cb;
    }
</style>

</head>
<body>
<div class="container mt-4">
    <h2>Edit Customer</h2>

    <?php if (!empty($errorMessage)): ?>
        <div class='alert alert-danger'><?= $errorMessage ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="ID" value="<?= $id ?>">

        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">Flavours</label>
            <div class="col-sm-6">
                <input type="text" name="Flavours" class="form-control" value="<?= $Flavours ?>">
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">price</label>
            <div class="col-sm-6">
                <input type="text" name="Price" class="form-control" value="<?= $Price ?>">
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">Stock</label>
            <div class="col-sm-6">
                <input type="text" name="Stock" class="form-control" value="<?= $Stock ?>">
            </div>
        </div>

        

        <div class="mb-3 row">
            <div class="offset-sm-3 col-sm-6">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="/ICECREAM/product.php" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
</body>
</html>
