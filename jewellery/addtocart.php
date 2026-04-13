<?php 
session_start();

if(isset($_SESSION['email'])){

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){

        $product_id = $_POST['id'];
        $product_pname = $_POST['pname'];
        $product_desction = $_POST['desction'];
        $product_price = $_POST['price'];
        $product_qty = $_POST['quantity'];
        $product_img = $_POST['img'];

        $product = [
            'id' => $product_id,
            'pname' => $product_pname,
            'desction' => $product_desction,
            'price' => $product_price,
            'quantity' => $product_qty,
            'img' => $product_img
        ];

        $product_exists = false;

        foreach($_SESSION['cart'] as $item){
            if($item['id'] == $product_id){
                $product_exists = true;
                break;
            }
        }

        if(!$product_exists){

            $_SESSION['cart'][] = $product;

            // OPTIONAL: Remove from wishlist after adding
            if(isset($_SESSION['wishlist'])){
                $key = array_search($product_id, $_SESSION['wishlist']);
                if($key !== false){
                    unset($_SESSION['wishlist'][$key]);
                    $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
                }
            }

            echo "<script>
                    alert('Product Added to Cart');
                    window.location.href='cart.php';
                  </script>";

        }else{

            echo "<script>
                    alert('Already Exists in Cart');
                    window.location.href='cart.php';
                  </script>";
        }

    }

}else{

    echo "<script>
            alert('Please Login First');
            window.location.href='login.php';
          </script>";
}
?>
