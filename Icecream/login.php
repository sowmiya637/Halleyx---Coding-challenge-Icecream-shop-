<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
<div class="container my-5">
    <h2>List of customers</h2>
    <a class="btn btn-primary" href="/ICECREAM/create.php"role="button">New customer</a>
    <br>
    <table class="table">
      <thead>
        <tr>
         <th>First_name</th>
          <th>Last_name</th>
          <th>Email</th>
          <th>Password</th>
          <th>Action</th>
</tr>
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

    $sql="SELECT * FROM login";
    $result=$connection->query($sql);

    if(!$result){
      die("Invalid query:".$connection->error);
    }
     header("Location: signin.php");
        exit();
    while($row=$result->fetch_assoc()){
      echo"
      <tr>
    <td>$row[First_name]</td>
    <td>$row[Last_name]</td>
    <td>$row[Email]</td>
    <td>$row[Password]</td>
    <td>
      <a class='btn btn-primary btn-sd' href='/ICE_DB/edit.php?ID=$row[Email]'>Edit</a>
      <a class='btn btn-danger btn-sd' href='/ICE_DB/delete.php?ID=$row[Email]'>Delete</a>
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
      
