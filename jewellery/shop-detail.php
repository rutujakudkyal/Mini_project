<?php 
include('header.php');

if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
    
}


?>



        <!-- Single Page Header start -->
        <div class="container-fluid page-header py-5">
            <h1 class="text-center text-white display-6">Shop Detail</h1>
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active text-white">Shop Detail</li>
            </ol>
        </div>
        <!-- Single Page Header End -->


         <!-- Single Product Start -->
        <div class="container-fluid py-5 mt-5">
            <div class="container py-5">
                <div class="row g-4 mb-5">
                    <div class="col-lg-8 col-xl-9">
                       <div class="row g-4">
<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "SELECT * FROM product WHERE id='$id'";
    $result1 = mysqli_query($con, $sql);

    $sql2 = "SELECT * FROM product INNER JOIN stock 
             ON product.id = stock.product_id 
             WHERE stock.product_id='$id'";
    $result2 = mysqli_query($con, $sql2);

    if(mysqli_num_rows($result2) > 0){
        $row = mysqli_fetch_assoc($result2);
?>
        
        <div class="col-lg-6">
            <div class="border rounded">
                <img src="../dashboard/file/<?php echo $row['img']; ?>" 
                     class="img-fluid rounded" alt="Image">
            </div>
        </div>

        <div class="col-lg-6">
            <p class="mb-3" style="font-size:20px;font-weight:bold;">Category: <?php echo $row['pname']; ?></p>
            <h5 class="fw-bold mb-3">₹ <?php echo $row['price']; ?></h5>

            <p class="mb-4"><?php echo $row['desction']; ?></p>

            <!-- ✅ ADD TO CART BUTTON -->
<form action="addtocart.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="hidden" name="pname" value="<?php echo $row['pname']; ?>">
    <input type="hidden" name="desction" value="<?php echo $row['desction']; ?>">
    <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
    <input type="hidden" name="img" value="<?php echo $row['img']; ?>">
    <input type="number" name="quantity" value="1" min="1" class="form-control w-25 mb-3">


        <button type="submit" class="btn border border-secondary rounded-pill px-4 py-2 text-primary"
            <?php if($row['qty'] == 0){ ?>
                onclick="alert('This product is out of stock'); return false;"
            <?php } ?>>
            <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to Cart
        </button>

        <?php
        if($row['qty'] == 0)
        {
            ?>
            <button class="btn btn-danger">Out of Stock</button>
            <?php 
        }
        ?>
</form>

        </div>

<?php
    } else {
        echo "<h3>Product not found!</h3>";
    }
} else {
    echo "<h3>Invalid product!</h3>";
}
?>
</div>

                    </div>
                    <div class="col-lg-4 col-xl-3">
                        <div class="row g-4 fruite">
                            <div class="col-lg-12">
                                <!-- <div class="input-group w-100 mx-auto d-flex mb-4"> 
                                    <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                                    <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                                </div>-->
                                <div class="mb-4">
                                    <h4>Categories</h4>
                                             <?php
                                             $sql="select * from category";
                                              $res=mysqli_query($con,$sql);
                                             while($row=mysqli_fetch_row($res)){
                                               ?>

                                    <ul class="list-unstyled fruite-categorie">
                                        <li>
                                            <div class="d-flex justify-content-between fruite-name">
                                                <a href="shop.php?id=<?php echo $row[0]; ?>"><i class="fas fa-apple-alt me-2"></i><?php echo $row[1];?></a>
                                                <span>(3)</span>
                                            </div>
                                        </li>

                                    </ul>
                                            <?php
                                              }
                                            ?>

                                </div>
                            </div>
                          
                              
                               
                        </div>
                    </div>
                </div>
             
            </div>
        </div>
    

                     <?php
                    include('footer.php');
                     ?>
