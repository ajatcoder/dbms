<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM properties WHERE property_id=$id");
}

header("Location: index.php");
exit();
?>
