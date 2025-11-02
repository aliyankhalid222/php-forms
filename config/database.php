<?php 
  session_start();
  // session_destroy();
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbName = "practice";


$conn = new mysqli(
  $servername, 
  $username,
   $password,
    $dbName
);
if($conn->connect_error){
  die ("Failed <br>".$conn->connect_error);

}


?>