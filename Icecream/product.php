<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<style>
  body {
    background-color: #ffc0cb;
  } 
.table-pink {
  background-color: #ffc0cb;
}

.table-pink th {
  background-color: #ffb6c1; 
  color: black;
}

.table-pink td {
  background-color: #ffe6eb; 
}

</style>
</head>
<body>
<div class="container my-5">
    <h2>List of Icecreams</h2>
   
     <div class="d-flex gap-2 mb-3">
  <a class="btn btn-primary" href="/ICECREAM/createproduct.php?id=10" role="button">New products</a>
  <a class="btn btn-primary" href="/ICECREAM/home.php?id=10" role="button">Back to Home</a> 
  <!-- <a class="btn" href="/ICECREAM/createproduct.php" role="button" style="background-color: #ff1493; border: none; color: white;">New products</a>
<a class="btn" href="/ICECREAM/home.php" role="button" style="background-color: #ff1493; border: none; color: white;">Back to Home</a> -->


</div>

  
    <br>
    <table class="table">
      <table class="table table-bordered table-hover table-pink">

      <thead>
        <tr>
         <th>Flavours</th>
          <th>Price</th>
          <th>Stock</th>
           <th>Action</th>
</tr>
<!-- <a class="btn btn-primary mt-3" href="/ICECREAM/home.php" role="button">Back to Home</a> -->



</thead> 
<tbody>
  <?php
  $servername = "localhost";
  $username = "root";
  $password="";
  $database="ICE_DB";

  $connection=new mysqli($servername,$username,$password,$database);

  if($connection->connect_error){
die("connection failed: " . $connection->connect_error);
  }

    $sql="SELECT * FROM product";
    $result=$connection->query($sql);

    if(!$result){
      die("Invalid query:".$connection->error);
    }
    while($row=$result->fetch_assoc()){
      echo"
      <tr>
    <td>$row[Flavours]</td>
    <td>$row[Price]</td>
    <td>$row[Stock]</td>
    
    <td>
      <a class='btn btn-primary btn-sd' href='/ICECREAM/edit.php?ID=$row[ID]'>Edit</a>
      <a class='btn btn-danger btn-sd' href='/ICECREAM/delete.php?ID=$row[ID]'>Delete</a>
</td>
</tr>
      ";
    }
  
  ?>
  <!-- <tr>
    
    <td>Sowmiya</td>
    <td>Ravichandiran</td>
    <td>sowmi@gmail.com</td>
    <td>sowmi123</td>
    
    <td>
      <a class="btn-btn-primary btn-sd" href='/ICE_DB/edit.php'>Edit</a>
      <a class="btn-btn-danger btn-sd" href='/ICE_DB/delete.php'>Delete</a>
</td>
</tr> -->
</tbody>
</table>
</div>