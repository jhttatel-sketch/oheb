<?php
include "db.php";

$id = $_GET['id'];

$sql = "UPDATE applications SET status='Approved' WHERE id='$id'";

if($conn->query($sql)){
    header("Location: admin.php");
}
?>