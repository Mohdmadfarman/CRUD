<?php
include("heade.php");
?>

<h1 style="margin-left:20px;">Update Record</h1>
<br>

<div style="display:flex; align-items: center; justify-content: center;">

<?php
$conn = mysqli_connect("localhost", "root", "", "crud") or die("connection failed");

$stdid = $_GET['id'];

// Fetch student record
$sql = "SELECT * FROM student WHERE sid = {$stdid}";
$result = mysqli_query($conn, $sql) or die("query unsuccessful");

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>

    <form style="background-color: aquamarine; width: 50%; padding: 20px; display: flex; flex-direction: column; gap: 15px;" action="directup.php" method="POST">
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
            // Fetch all classes
            $sql1 = "SELECT * FROM studentclass";
            $result1 = mysqli_query($conn, $sql1) or die("query unsuccessful");

            if (mysqli_num_rows($result1) > 0) {
                echo '<select name="class">';
                while ($row1 = mysqli_fetch_assoc($result1)) {
                    // $selected = ($row1['cid'] == $row['cid']) ? "selected" : "";
                    if($row1['cid'] == $row['sclass']){
                        $select="selected";

                    }else{
                        $select="";

                    }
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

<?php
    }
}
?>

</div>
