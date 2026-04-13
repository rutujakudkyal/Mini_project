<?php
session_start();
include('config.php'); // make sure to include DB connection if needed

$id     = $_POST['id'];     // product id
$action = $_POST['action'];

foreach ($_SESSION['cart'] as $key => $item) {

    if ($item['id'] == $id) {

        // 🔹 fetch stock from database
        $res = mysqli_query($con, "SELECT qty FROM stock WHERE id = $id LIMIT 1");
        $row = mysqli_fetch_assoc($res);
        $stock = $row['qty'];

        if ($action == 'increase') {
            if ($_SESSION['cart'][$key]['quantity'] < $stock) {
                $_SESSION['cart'][$key]['quantity'] += 1;
            } else {
                echo "<script>
                        alert('Only $stock items available');
                        window.location='cart.php';
                      </script>";
                exit();
            }
        }

        if ($action == 'decrease') {
            if ($_SESSION['cart'][$key]['quantity'] > 1) {
                 $_SESSION['cart'][$key]['quantity'] -= 1;
            }
        }

        break;
    }
}

header("Location: cart.php");
exit;
?>