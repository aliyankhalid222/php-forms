<?php
  include("config/database.php");
  include('auth.php');


if(isset($_GET['id'])){
 $sql = "select * from users where sno=".$_GET['id'];
 $res = $conn->query($sql);
 $fnl = mysqli_fetch_assoc($res);

}
else{
    echo"error".$conn->error;
}
  if(isset($_POST['submit'])){
    extract($_POST);
    $date = date("Y-m-d H:i:s");
    $sql= "UPDATE users SET name='$username', password ='$password' where sno =".$_GET['id'];
     $rez = $conn->query($sql);
    //  echo "<pre>";
    //  print_r($rez);
     if($rez){
        echo "user sign up succesfully";

     }else{
        echo "Fatal error".$conn->error;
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
        <h2>Edit Form</h2>

        <form action="edit.php?id=<?php echo $fnl['sno']?>" method="post">
            <div class="container">
                <label for="uname"><b>Username</b></label>
                <input type="text" placeholder="Enter Username" name="username" required value="<?php echo $fnl['name']?>">

                <label for="psw"><b>Password</b></label>
                <input type="text" placeholder="Enter Password" name="password" required value="<?php echo $fnl['password']?>">

                <button type="submit" name="submit">Signup</button>
            </div>
        </form>

        <div class="container" style="background-color:#f1f1f1">
            <a href="user.php" class="footerbtn">All Users</a>
            <a href="user.php" class="footerbtn">Logout</a>


            <a href="logout.php" class="footerbtn">Logout</a>

        </div>
    </section>

</body>

</html>