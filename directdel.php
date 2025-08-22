<?php
if(isset($_GET['id'])){
  
    $id=$_GET['id'];

    echo "id is".$id;

      $conn= mysqli_connect("localhost","root","","crud") or die("connection failled");

        $sql="delete from student where sid={$id}";   

              $result =mysqli_query($conn,$sql) or die("query unsuccessfull");
 header("Location: http://localhost/new/php%20form/student/index.php");

mysqli_close($conn);

}        

?>