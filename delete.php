<?php
include 'conn.php';
$id=$_GET['id'];
$delete="DELETE FROM study WHERE id='$id'";
$result=$conn->query($delete);
header("location:select.php");
?>