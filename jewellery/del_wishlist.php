<?php
session_start();

if(isset($_GET['id'])) {

    $id = intval($_GET['id']);

    if(isset($_SESSION['wishlist'])) {

        // Find product in wishlist
        $key = array_search($id, $_SESSION['wishlist']);

        if($key !== false) {
            unset($_SESSION['wishlist'][$key]);
        }

        // Re-index array
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
    }

    header("Location: wishlist.php");
    exit();

}

?>
