<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
<?php 
include("heade.php");

    

?>
 <h1 style="margin-left: 64px; margin-top:30px">All Records</h1>
    <br>
    <?php
    $conn= mysqli_connect("localhost","root","","crud") or die("connection failled");

    $sql= "select * from student join studentclass where student.sclass=studentclass.cid";

   $result =mysqli_query($conn,$sql) or die("query unsuccessfull");

   if(mysqli_num_rows($result)>0){

   
    
   


    
    
    ?>


   <div style="display: flex; align-items: center; justify-content: center;">
     <table border="1"; style="width: 90%;">
        <tr style="background-color: black; color: white; height: 40px;">
        <th>ID</th>
        <th>NAME</th>
        <th>ADDRESS</th>
        <th>CLASS</th>
        <th>PHONE</th>
        <th>ACTION</th>
    </tr>
    <?php
    while($row=mysqli_fetch_assoc($result)){
        // print_r($row);

    
    ?>
    <tr style="height: 40px;">
        <td><?php echo $row['sid'] ?></td>
        <td><?php echo $row['sname'] ?></td>
        <td><?php echo $row['saddress'] ?></td>
        <td><?php echo $row['cname'] ?></td>
        <td><?php echo $row['sphone'] ?></td>
        <td><a style="background-color: orange; padding:5px; border-radius: 2px; margin-right: 10px; margin-left: 50px; text-decoration: none;" href="edit.php?id=<?php echo $row['sid'] ?>">Edit</a>  <a style="background-color: orange; padding:5px; border-radius: 2px; margin-right: 10px; margin-left: 50px; text-decoration: none;" href="directdel.php?id=<?php echo $row['sid'] ?>">Delete</a></td>
    </tr>
    <?php } ?>
       
    </table>
    <?php }
    else{
        // Styled "No Records Found" message
        echo "
        <div style='text-align: center; margin-top: 30px;'>
            <div style='display: inline-block; padding: 20px; background-color: #ffe6e6; border: 2px solid red; border-radius: 10px;'>
                <h2 style='color: red; margin: 0;'>❌ No Records</h2>
                <p style='color: #555;'>We couldn't find any record 
                <a href='{$_SERVER['PHP_SELF']}' 
                   style='display: inline-block; padding: 8px 15px; background-color: red; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;'>
                    🔄 Try Again
                </a>
            </div>
        </div>
        ";
    } 
    
    mysqli_close($conn);
    ?>
   </div>