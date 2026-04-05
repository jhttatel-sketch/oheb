<?php
include "db.php";

$id = $_GET['id'];

$sql = "UPDATE applications SET status='Rejected' WHERE id='$id'";

if($conn->query($sql)){
    header("Location: admin.php");
}
?>