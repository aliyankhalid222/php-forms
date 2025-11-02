<!--
//  if(isset($_POST["submit"])){
//   if(empty($_POST["username"])&& (empty($_POST["password"]))){
//     echo "Both is  name is empety";
//   }
//   if((empty($_POST["password"]))){
//     echo "Pass is empty";
//   }
//   else{
//         echo $_POST["password"];

//     echo"Login successfully";
//   }
    
//  }

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form</title>
</head>
<body>
  <form action="index.php" method="post">
    <div>
    <label for="Name">Name</label>
    <input type="text" name="username" >
    </div><br>
    <div>
    <label for="Password">Password</label>
    <input type="password" name="password" >
    </div>
    <br><br>
    <button type="submit" name="submit">Login</button>
  </form>
    <br><br><br><br><br>


  <a href="./index.php">Home</a>
</body>
</html> -->

<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form action="./index.php" method="post">
    <label >Select your choice</label><br>
    <input type="checkbox" name="Course[]" value="PHP">PHP</input><br>
    <input type="checkbox" name="Course[]" value="Wordpres">Wordpress</input><br>
    <input type="checkbox" name="Course[]"value="Pythom">Python</input><br>

    <input type="submit" value="Confirm" name="confirm">


  </form>
</body>
</html>

// if(isset($_POST["confirm"])){
//   // $course = $_POST["Course"];
//   $course=null;
//   if(isset($_POST["Course"])){
//       $course = $_POST["Course"];


//   }

// }
// if (isset($_POST['confirm'])) {
//   $Course = $_POST["Course"];
//   echo $Course[2]."<br>";
//   foreach($Course as $f){
//     echo "You have".$f;
//   }
  
//   // print_r($_POST);
//   exit;
// }
  // $course = null;
  
//   if (empty($_POST['Course'])) {
//     echo "Please select a course first.";
//   } else {
//     $course = $_POST['Course'];
//     echo "You selected: " . $course;
//   }

// }

// if ($course == "PHP"){
//   echo "YOu have select PHP";
// }
// elseif($course == "Wordpres"){
//   echo "Your have select Wordpress";

// }
// elseif($course =="Pythom"){
//   echo"You have selected Pythom";
// }
// else{
//   echo"Plez select any one";
// }
// 
<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbName = "practice";

// $conn = new mysqli($servername, $username, $password, $dbName);

// if ($conn->connect_error) {
//   die("Connection failed: " . $conn->connect_error);
// } else {
//   echo "suc";
// } 
echo "Hellooo";

?>

