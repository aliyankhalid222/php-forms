<?php 

  include("config/database.php");
  include('auth.php');


  if(isset($_GET['id'])){
    $sql= "DELETE FROM users where sno =".$_GET["id"];
    $res = $conn ->query($sql);
     if($res){
    echo "User has been deleted";
  }else{
    echo "Invalid user";
  }

  }
 
  
  $sql = "select * from users";
  $rez = $conn->query($sql);




 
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
        <?php  include("include/session.php")?>
        <h2>All Users</h2>

        <table id="users">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            
            <tbody>
                <?php 
                if($rez->num_rows>0){
                 while($row = mysqli_fetch_assoc($rez)){

                ?>

               
                        <tr>
                            <td>
                                <?php echo$row ['name']  ?>
                            </td>
                            <td>
                                <?php echo date("d-m-Y H:i:A",strtotime($row['created_at']) )  ?>

                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo$row ['sno'] ?>" class="button edit">Edit</a>
                                <a href="user.php?id=<?php echo$row ['sno'] ?>" class="button delete">Delete</a>
                            </td>
                        </tr>
                    <?php }
                }else{
                    echo "<tr><td>No record found</tr></td>";
                }
                 ?>
            
            </tbody>
        </table>

        <div class="container" style="background-color:#f1f1f1">
            <a href="register.php" class="footerbtn">Add User</a>

            <a href="logout.php" class="footerbtn">Logout</a>
        </div>
    </section>

</body>

</html>