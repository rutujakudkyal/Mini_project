<?php
session_start();

session_unset(); // removes all variables

session_destroy(); // destroys session

// echo "<h2> Session destroyed!</h2> <br>";
// echo " Thank you for visit";
//  header("Location: login.php");

                 echo "<script>alert('Thank you for visiting');
                 window.location.href='login.php';</script>";

exit();
?>


