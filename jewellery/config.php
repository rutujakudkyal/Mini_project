<?php
$con = mysqli_connect('localhost','root','','jewellary');

if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
