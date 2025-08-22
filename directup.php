<?php
if(isset($_POST['name'])){
    $sid=$_POST['sid'];
    $name=$_POST['name'];
    $address=$_POST['address'];
    $class=$_POST['class'];
    $phone=$_POST['contact'];

    print_r($_POST);

      $conn= mysqli_connect("localhost","root","","crud") or die("connection failled");

              $sql= "update student set sname='{$name}',saddress='{$address}',sclass='{$class}',sphone='{$phone}' where sid={$sid}";

              $result =mysqli_query($conn,$sql) or die("query unsuccessfull");
 header("Location: http://localhost/new/php%20form/student/index.php");

mysqli_close($conn);

}        

?>