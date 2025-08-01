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
  background-color: #ffb6c1; /* Slightly darker for headers */
  color: black;
}

.table-pink td {
  background-color: #ffe6eb; /* Light variant for cells */
}
</style>

</head>
<body>
<div class="container my-5">
    <h2>List of customers</h2>
    <!-- <a class="btn btn-primary" href="/ICECREAM/register.html"role="button">Add Customers</a> -->
    <div class="d-flex gap-2 mb-3">
  <a class="btn btn-primary" href="/ICECREAM/createcustomer.php?id=10" role="button">Add New Customers</a>
  <a class="btn btn-primary" href="/ICECREAM/home.php?id=10" role="button">Back to Home</a>
</div>

    <br>
    <table class="table">
      <table class="table table-bordered table-hover table-pink">
      <thead>
        <tr>
          <th>ID</th>
         <th>Name</th>
          <th>Email</th>
          <th>Status</th>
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

    $sql="SELECT * FROM login";
    $result=$connection->query($sql);

    if(!$result){
      die("Invalid query:".$connection->error);
    }
    while($row=$result->fetch_assoc()){
      echo"
      <tr>
      <td>$row[ID]</td>
    <td>$row[First_name]</td>
    <td>$row[Email]</td>
    <td>" . ($row['is_blocked'] == 0 ? 'Unblock' : 'Block') . "</td>
   
    <td>
      <a class='btn btn-danger btn-sd' href='/ICECREAM/customerdelete.php?ID=$row[ID]'>Delete</a>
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