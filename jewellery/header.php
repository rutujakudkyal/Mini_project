<?php
// $con = mysqli_connect('localhost','root','','jewellary');

// if (!$con) {
//     die("Database connection failed");
// }
include ('config.php');

session_start();

$name = "";

if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    $sql1 = "select * from registration where email='$email'";
    $res = mysqli_query($con, $sql1);
    $row = mysqli_fetch_row($res);
    $name = $row[1];
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Fruitables - Vegetable Website Template</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body>

        <!-- Spinner Start -->
        <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-primary" role="status"></div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar start -->
        <div class="container-fluid fixed-top">
            <div class="container topbar bg-primary d-none d-lg-block">
                <div class="d-flex justify-content-between">
                    <div class="top-info ps-2">
                        <small class="me-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i> <a href="#" class="text-white">123 Street, New York</a></small>
                        <small class="me-3"><i class="fas fa-envelope me-2 text-secondary"></i><a href="#" class="text-white">Email@Example.com</a></small>
                    </div>
                     <div class="top-link pe-2">
                        <!-- <a href="#" class="text-white"><small class="text-white mx-2">Privacy Policy</small>/</a> -->
                        <!-- <a href="#" class="text-white"><small class="text-white mx-2">Terms of Use</small>/</a> -->
                        <!-- <a href="#" class="text-white"><small class="text-white ms-2">Sales and Refunds</small></a> -->
                            <i class="fas fa-user fa-2x"></i>
                            

<?php

// show alert once
if (isset($_SESSION['login_success']) && isset($_SESSION['email'])) {
    echo "<script>alert('Login successful');</script>";
    unset($_SESSION['login_success']);
}?>

<?php
if (!isset($_SESSION['email'])) {
?>
    <a href="login.php" class="btn btn-primary">Login</a>
<?php
} else {
?>
    <a href="logout.php" class="btn btn-primary">Logout</a>
    &nbsp;
    <span><?php echo htmlspecialchars($name); ?></span>
<?php
}
?>



                    </div>
                </div>
            </div>
            <div class="container px-0">
                <nav class="navbar navbar-light bg-white navbar-expand-xl">
                        <a href="index.php" class="navbar-brand d-flex align-items-center">
                        <img src="../dashboard/file/logo.png"
                         alt="Swarnika Jewels Logo"
                           height="50"
                             width="50"
                           class="rounded-circle border border-2 border-primary me-2">
                           <h1 class="text-primary display-6 mb-0">Swarnika Jewels</h1>
                        </a>

                    <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars text-primary"></span>
                    </button>
                    <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                        <div class="navbar-nav mx-auto">
                            <a href="index.php" class="nav-item nav-link active">Home</a>
                            <a href="testimonial.php" class="nav-item nav-link">Testimonial</a>
                            <a href="about.php" class="nav-item nav-link">About Us</a>


                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Category</a>
                                <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                 <?php
                                 $sql="select * from category";
                                $res=mysqli_query($con,$sql);
                                    while($row=mysqli_fetch_row($res)){
                                     ?>
                                    <!-- <a href="cart.php" class="dropdown-item">Cart</a> -->

                                     <a href="shop.php?id=<?php echo $row[0];?>" class="dropdown-item"><?php echo $row[1];?></a>


                                     <?php
                                    }
                                    ?>
                                </div>
                            </div>
                            <a href="contact.php" class="nav-item nav-link">Contact</a>
                        </div>

                        <div class="d-flex m-3 me-0 align-items-center">

    <!-- Cart Dropdown -->
    <div class="nav-item dropdown me-4">
        <a href="#" class="nav-link dropdown-toggle p-0" data-bs-toggle="dropdown">
            <i class="fa fa-shopping-bag fa-2x"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-end m-0 bg-secondary rounded-0">
            <a href="cart.php" class="dropdown-item">Cart</a>
        </div>
    </div>

    <!-- User Dropdown -->
    <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle p-0" data-bs-toggle="dropdown">
            <i class="fas fa-user fa-2x"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-end m-0 bg-secondary rounded-0">
            <a href="profile.php" class="dropdown-item">Profile</a>
            <a href="wishlist.php" class="dropdown-item">Wishlist</a>
            <a href="logout.php" class="dropdown-item">Logout</a>
        </div>
    </div>

</div>

                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->


        <!-- Modal Search Start -->
        <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content rounded-0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center">
                        <div class="input-group w-75 mx-auto d-flex">
                            <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Search End -->
