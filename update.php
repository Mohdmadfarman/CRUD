<?php 
include("heade.php");
?>
<h1 style="margin-left:20px;">Update Record</h1>
<br>

<div style="display: flex; align-items: center; justify-content: center;">
    <!-- First form to get the ID -->
    <form style="background-color: aquamarine; width: 50%; height: 200px; display: flex; align-items: center; flex-direction: column; justify-content: center;" 
          action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <div>
            <label for="id">ID :</label>
            <input type="text" name="id" id="id">
        </div>
        <br><br>
        <button type="submit">Show</button>
    </form>
</div>

<?php
if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = $_POST['id'];
    $conn = mysqli_connect("localhost", "root", "", "crud") or die("Connection failed");

    $sql = "SELECT * FROM student WHERE sid={$id}";
    $result = mysqli_query($conn, $sql) or die("Query unsuccessful");

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
?>
            <!-- Second form to update the record -->
            <div style="display: flex; align-items: center; justify-content: center; margin-top: 20px;">
                <form style="background-color: aquamarine; width: 50%; padding: 20px; display: flex; flex-direction: column; gap: 15px;" 
                      action="directup.php" method="POST">
                    
                    <input type="hidden" name="sid" value="<?php echo $row['sid']; ?>">

                    <div>
                        <label>Name</label>
                        <input type="text" name="name" value="<?php echo $row['sname']; ?>">
                    </div>

                    <div>
                        <label>Address</label>
                        <input type="text" name="address" value="<?php echo $row['saddress']; ?>">
                    </div>

                    <div>
                        <label>Class</label>
                        <?php
                        $sql1 = "SELECT * FROM studentclass";
                        $result1 = mysqli_query($conn, $sql1) or die("Query unsuccessful");

                        if (mysqli_num_rows($result1) > 0) {
                            echo '<select name="class">';
                            while ($row1 = mysqli_fetch_assoc($result1)) {
                                $select = ($row1['cid'] == $row['sclass']) ? "selected" : "";
                                echo "<option {$select} value='{$row1['cid']}'>{$row1['cname']}</option>";
                            }
                            echo "</select>";
                        }
                        ?>
                    </div>

                    <div>
                        <label>Phone</label>
                        <input type="text" name="contact" value="<?php echo $row['sphone']; ?>">
                    </div>

                    <button type="submit">Update</button>
                </form>
            </div>
<?php
        }
    } else {
        echo "<p style='text-align:center; color:red;'>No record found for ID: $id</p>";
    }
   
}
n
?>
