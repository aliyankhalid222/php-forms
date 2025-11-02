 <?php
 
//  $date =date("Y-m-d H:i:s");
//  include("config/database.php");
//  $sql="insert into users(name,password,created_at)values('Aliyan khalid','Abcde23','$date')";
//  $rez=$conn->query($sql);
//  if($rez){
//   echo"Established........";
//  }else{
//   echo "Fatal error".$conn->error;
//  }

 include("config/database.php");


    // $sql = "update  users  set name ='Alyan' where sno=34";
    // $sql = "delete from users where sno =34";
    // $rez = $conn->query($sql);
    // if($rez){
    //   echo "modify succesfully";
    // }
    // else{
    //   echo "Error".$conn->error;
    // }
 $sql = "select * from users";
 $rez = $conn->query($sql);
 if($rez->num_rows>0){
   while($row=$rez->fetch_assoc()){
    echo"<pre>";
    print_r($row);
   }
   
   }
   else{
    echo "error".$conn->error;
  }
//  if($rez->num_rows >0){
//   while($row = $rez->fetch_assoc()){
//     echo "<pre>";
//     print_r($row);
//   }

//  }


 

?>



