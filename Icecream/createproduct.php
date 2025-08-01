<?php
$servername = "localhost";
  $username = "root";
  $password="";
  $database="ICE_DB";

  $connection=new mysqli($servername,$username,$password,$database);
$Flavours= "";
$Price= "";
$Stock= "";
$errorMessage = "";
$successMessage= "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $Flavours=$_POST["Flavours"];
    $Price=$_POST["Price"];
    $Stock=$_POST["Stock"];


    do{
        if(empty($Flavours) || empty($Price) || empty($Stock) ){
            $errorMessage="All the fields are required";
            break;
        }
       
        $sql="INSERT INTO product(Flavours,Price,Stock) VALUES('$Flavours','$Price','$Stock')";
        $result=$connection->query($sql);
        if(!$result){
            $errorMessage="Invalid query:".$connection->error;
            break;
        }
        $Flavours= "";
        $Price= "";
        $Stock= "";
        $successMessage="Product added correctly";
        header("location:/ICECREAM/product.php");
        exit;
    }while(false);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<style>
  body {
    background-color: #ffc0cb;
  }
  .form-box {
    background-color: #ffe6ea; /* Light pink */
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }
</style>

</head>
<body>
    <!-- <div class="container sd-5">
        <h2>New products</h2> -->
        <div class="container sd-5">
  <h2>New products</h2>
  <div class="form-box">


        <?php
        if(!empty($errorMessage)){
            echo "<div class='alert alert-warning alert-dismissable fade show' role='alert'>
            <strong>$errorMessage</strong>
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
            ";
        }
        ?>
        <form method="post">
            <div class="row nb-3">
                <label class="col-sm-3 col-form-label">Flavours</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="Flavours" value="<?php echo $Flavours; ?>">
</div>
</div>
<div class="row nb-3">
                <label class="col-sm-3 col-form-label">Price</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="Price" value="<?php echo $Price; ?>">
</div>
</div>
<div class="row nb-3">
                <label class="col-sm-3 col-form-label">Stock</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="Stock" value="<?php echo $Stock; ?>">
</div>
</div>
<?php
if(!empty($successMessage)){
    echo"
    <div class='row mb-3'>
    <div class='offset-sm-3 col-sm-6'>
    <div class='alert alert-success alert-dismissible fade show'role='alert'>
    <strong>$successMessage</strong>
    <button type='buttton' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></buttton>
    </div>
    ";
}
?>

<div class="row nb-3">
    <div class="offset-sm-3 col-sm-3 d-grid">
        <button type="submit" class="btn btn-primary">Submit</button>
</div>
<div class="col-sm-3 d-grid">
    <a class="btn btn-outline-primary" href="/ICECREAM/product.php" role="button">Cancel</a>
</div>
</div>
</form>
</div>

</body>

</html>
<script>
    $('#Submit').click(function (event) {
