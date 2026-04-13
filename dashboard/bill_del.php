<?php
include('header.php');
$id=$_GET['id'];
$sql= "delete from bill_detail where id='$id'";
if (mysqli_query($con,$sql))
     {
        echo "<script>alert('Record Delete');
        window.location.href='bill_table.php';</script>";
     } 
 else {
        echo "Error: " . mysqli_error($con);
}

include('footer.php');
?>
