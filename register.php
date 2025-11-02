<?php
  include("config/database.php");
  include('auth.php');

  if(isset($_POST['submit'])){
    extract($_POST);
    $date = date("Y-m-d H:i:s");
    $sql= "INSERT INTO users (name,password,created_at) VALUES ('$username','$password','$date')";
     $rez = $conn->query($sql);
     if($rez){
         $_SESSION['success']="user sign up succesfully";


     }else{
         $_SESSION['error']="error".$conn->error;

     }
     header("Location:user.php");


  }


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="css/style.css" rel="stylesheet">
    <title>PHP CRUD Application</title>
</head>

<body>
    <section class="section">
        <h2>Register Form</h2>

        <form action="register.php" method="post">
            <div class="container">
                <label for="uname"><b>Username</b></label>
                <input type="text" placeholder="Enter Username" name="username" required >

                <label for="psw"><b>Password</b></label>
                <input type="text" placeholder="Enter Password" name="password" required >

                <button type="submit" name="submit">Signup</button>
            </div>
        </form>

        <div class="container" style="background-color:#f1f1f1">
            <a href="user.php" class="footerbtn">All Users</a>

            <a href="login.php" class="footerbtn">Logout</a>

        </div>
    </section>

</body>

</html>