<?php
  include("config/database.php");
  if(isset($_POST['submit'])){
    extract($_POST);
    $sql ="SELECT * FROM users where name='$username' AND password = '$password'";
    $rez = $conn->query($sql);
    if($rez->num_rows){
        $_SESSION['User_login']=true;
        $_SESSION['data']=mysqli_fetch_assoc($rez);
        header("Location:user.php");
        
    }
    else{
        $_SESSION["error"]="invalid user";
    }
    
    
     
  }


?>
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
         <?php  include("include/session.php")?>

        <h2>Login </h2>

        <form action="login.php" method="post">
            <div class="container">
                <label for="uname"><b>Username</b></label>
                <input type="text" placeholder="Enter Username" name="username" required >

                <label for="psw"><b>Password</b></label>
                <input type="text" placeholder="Enter Password" name="password" required >
                <button type="submit" name="submit">Login</button>
                <!-- <p>Don’t have an account? <a href="register.php">Register here</a></p> -->




            </div>
        </form>

      

        </div>
    </section>

</body>

</html>