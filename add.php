<?php
include("heade.php");

?>
 <h1 style="margin-left:20px;">Add New Record</h1>
   <br>

 
  <div style="display:flex; flex; align-items: center; justify-content: center;">
      <form style="background-color: aquamarine; width: 50%; height: 300px; display: flex; align-items: center; flex-direction: column; justify-content: center;" action="set.php" Method="POST">
    <div>
        <label for="">Name</label>
        <input type="text" name="name" id="">
    </div>
    <br>
    <br>
    <div>
        <label for="">Address</label>
        <input type="text" name="address" id="">
    </div>
     <br>
    <br>
    <div>
        <label for="">Class</label>
        <select name="class" id="">
             <?php 
              $conn= mysqli_connect("localhost","root","","crud") or die("connection failled");

              $sql= "select * from studentclass";

              $result =mysqli_query($conn,$sql) or die("query unsuccessfull");

              while($row=mysqli_fetch_assoc($result)){

              
   
           ?>
            <option value=<?php echo $row['cid'] ?>><?php echo $row['cname'] ?></option>

            <?php } ?>
            
        </select>
    </div>
     <br>
    <br>
    <div>
        <label for="">Phone</label>
        <input type="text" name="contact">
    </div>
    <br>
    <button>Save</button>

   </form>


  </div>