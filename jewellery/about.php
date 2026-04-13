<?php 
include('header.php');

if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}
?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">About Us</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active text-white">About Us</li>
    </ol>
</div>
<!-- Page Header End -->

<!-- About Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="p-5 bg-light rounded">
            <div class="row g-5">

                <!-- Image Section -->
                <div class="col-lg-6">
                    <img src="../admindashboard/dashboard/file/he4.jpg" class="img-fluid rounded w-100" alt="STAC Jewellery">
                </div>

                <!-- Our Story -->
                <div class="col-lg-6 d-flex align-items-center">
                    <div>
                        <h2 class="text-primary mb-4">Our Story</h2>
                        <p>
                            At <strong>Swarnika</strong>, we believe fine jewellery should move with you — from work to play,
                            dressed up or dressed down, and everything in between. Minimal everyday fine jewellery
                            is at the heart of everything we create.
                        </p>
                        <p>
                            Designed for those who appreciate the beauty of simplicity, our pieces are crafted
                            to feel effortless yet refined. Jewellery at Swarnika isn’t meant to stay locked away —
                            it’s made to be worn, loved, and lived in.
                        </p>
                        <p>
                            Crafted in 14kt and 18kt gold, each design balances durability with timeless elegance.
                            We offer both natural and lab-grown diamonds, ensuring the same brilliance, sparkle,
                            and strength — giving you the freedom to choose what matters most to you.
                        </p>
                    </div>
                </div>

                <!-- Why STAC -->
                <div class="row g-5 align-items-center mt-5">

                <!-- Information Left -->
                <div class="col-lg-6">
                 <h2 class="text-primary mb-4">Why Swarnika</h2>
                  <p>
                  Luxury should feel fun, effortless, and within reach. At Swarnika, we design
                  jewellery that fits seamlessly into your lifestyle — light, versatile, and
                  never high-maintenance.
                  </p>
                   <p>
                    Crafted in gold and diamonds, our creations bring together elegance and
                    practicality in a way that feels modern and personal.
                    </p>
                   <p>
                     Based and built in Mumbai, Swarnika was envisioned as jewellery that moves
                      with you — from morning coffee runs to late-night celebrations, from
                      work desks to festive wardrobes.
                   </p>
                   <p>
                    Whether worn solo for a minimal look or layered for a bold Swarnika's style,
                     our jewellery gives you the freedom to wear luxury your way.
                   </p>
                 </div>

                 <!-- Image Right -->
                    <div class="col-lg-6">
                    <img src="../admindashboard/dashboard/file/baneer.jpg"
                     class="img-fluid rounded w-100"
                      alt="STAC Jewellery Banner">
                  </div>

                </div>

            </div>
        </div>
    </div>
</div>
<!-- About End -->

<?php include('footer.php'); ?>
