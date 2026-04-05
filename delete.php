<?php
include "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM applications WHERE id='$id'";

if($conn->query($sql)){
    header("Location: admin.php");
}
?>