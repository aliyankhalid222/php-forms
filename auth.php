<?php 



if(isset($_SESSION['User_login'])){
    return true;
}
else{
    header("Location: login.php");
    exit;
 }

?>




