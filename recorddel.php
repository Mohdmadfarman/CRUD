<?php 
include('heade.php');
if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = $_POST['id'];

    $conn = mysqli_connect("localhost", "root", "", "crud") or die("Connection failed");

    $sql = "DELETE FROM student WHERE sid = {$id}";
    $result = mysqli_query($conn, $sql) or die("Query unsuccessful");

    // Check if any record was deleted
    if (mysqli_affected_rows($conn) > 0) {
        mysqli_close($conn);
        header("Location: http://localhost/new/php%20form/student/index.php");
        exit(); // Always exit after header redirection
    } else {
        echo "<p style='color:red; text-align:center; font-weight:bold;'>❌ No record found for ID: {$id}</p>";
    }
} else {
    echo "<p style='color:red; text-align:center; font-weight:bold;'>⚠️ Please provide a valid ID</p>";
}
?>
