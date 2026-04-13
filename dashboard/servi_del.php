<?php
include('header.php');

if (!isset($_GET['id'])) {
    die("Invalid ID");
}

$id = intval($_GET['id']);

$sql = "DELETE FROM serviced WHERE id = $id";

if (mysqli_query($con, $sql)) {
    echo "<script>
        alert('service Deleted');
        window.location.href='service_table.php';
    </script>";
} else {
    echo "Error: " . mysqli_error($con);
}

include('footer.php');
?>
