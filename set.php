<?php
echo "hiiiii";
if(isset($_POST['name'])){
    $name=$_POST['name'];
    $address=$_POST['address'];
    $class=$_POST['class'];
    $phone=$_POST['contact'];

    print_r($_POST);

      $conn= mysqli_connect("localhost","root","","crud") or die("connection failled");

              $sql= "insert into student(sname,saddress,sclass,sphone) values ('{$name}','{$address}','{$class}','{$phone}')";

              $result =mysqli_query($conn,$sql) or die("query unsuccessfull");

header("Location: http://localhost/new/php%20form/student/index.php");

mysqli_close($conn);

}

?>