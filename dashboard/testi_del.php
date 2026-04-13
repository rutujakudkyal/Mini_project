<?php
include('header.php');

if (!isset($_GET['id'])) {
    die("Invalid ID");
}

$id = intval($_GET['id']);

$sql = "DELETE FROM testimonial WHERE id = $id";

if (mysqli_query($con, $sql)) {
    echo "<script>
        alert('Testimonial Deleted');
        window.location.href='testimonial_table.php';
    </script>";
} else {
    echo "Error: " . mysqli_error($con);
}

include('footer.php');
?>
