<?php
$servername = "localhost";
  $username = "root";
  $password="";
  $database="ICE_DB";

  $connection=new mysqli($servername,$username,$password,$database);
$First_name= "";
$Last_name= "";
$Email= "";
$Password= "";
$errorMessage = "";
$successMessage= "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $First_name=$_POST["First_name"];
    $Last_name=$_POST["Last_name"];
    $Email=$_POST["Email"];
    $Password=$_POST["Password"];


    do{
        if(empty($First_name) || empty($Last_name) || empty($Email) || empty($Password)){
            $errorMessage="All the fields are required";
            break;
        }
       
        $sql="INSERT INTO login(First_name,Last_name,Email,Password) VALUES('$First_name','$Last_name','$Email','$Password')";
        $result=$connection->query($sql);
        if(!$result){
            $errorMessage="Invalid query:".$connection->error;
            break;
        }
        $First_name= "";
        $Last_name= "";
        $Email= "";
        $Password= "";
        $successMessage="Client added correctly";
        header("location:/ICECREAM/login.php");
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
</head>
<body>
    <div class="container sd-5">
        <h2>New customers</h2>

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
                <label class="col-sm-3 col-form-label">First_name</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="First_name" value="<?php echo $First_name; ?>">
</div>
</div>
<div class="row nb-3">
                <label class="col-sm-3 col-form-label">Last_name</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="Last_name" value="<?php echo $Last_name; ?>">
</div>
</div>
<div class="row nb-3">
                <label class="col-sm-3 col-form-label">Email</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="Email" value="<?php echo $Email; ?>">
</div>
</div><div class="row nb-3">
                <label class="col-sm-3 col-form-label">Password</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="Password" value="<?php echo $Password; ?>">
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
    <a class="btn btn-outline-primary" href="/ICE_DB/login.html" role="button">Cancel</a>
</div>
</div>
</form>
</div>

</body>
</html>
