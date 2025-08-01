<?php

    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
if (isset($_GET["ID"])){
    $ID=$_GET["ID"];
    // echo "hi";
    // echo "$ID";
    // echo "hiii";

    $servername="localhost";
    $username="root";
    $password="";
    $database="ice_db";

    $connection=new mysqli($servername,$username,$password,$database);
    if ($connection->connect_error) {

        die("Connection failed: " . $connection->connect_error);

    }
    $sql="DELETE FROM login WHERE id='$ID'";
    $connection->query($sql);

            header("location:/ICECREAM/customer.php");
        exit;

}
    }

    
?>
