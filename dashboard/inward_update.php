<?php
include('header.php');

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Inward ID");
}
$id = intval($_GET['id']);

$sql1 = "SELECT * FROM inward WHERE id = $id";
$res  = mysqli_query($con, $sql1);
$row  = mysqli_fetch_assoc($res);

if (isset($_POST['store'])) {

    $product_id  = $_POST['product_id'];
    $qty  = $_POST['qty'];


    $sql = "UPDATE inward SET
            product_id='$product_id',
            qty='$qty'
            WHERE id=$id";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Record Updated'); window.location='inward_table.php';</script>";
    }
}
?>




                    <!-- content starts -->
                    <div class="main-content">
                        <!-- Begin Page Content -->
                        <div class="container-fluid px-lg-4">
                            <div class="row">
                                <div class="col-md-12 mt-lg-4 mt-4">
                                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                                        <h1 class="h3 mb-0 text-gray-800">Inward</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Begin Page Content -->
                        <div class="inner-content">
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <div class="page-body">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-12">
                                                <div class="white_box mb_30">
                                                    <div class="row justify-content-center">
                                                        <div class="col-lg-6">
                                                            <!-- sign_in  -->
                                                            <div class="modal-content cs_modal">
                                                                <div class="modal-header theme_bg_1 justify-content-center">
                                                                    <h5 class="modal-title text_white">Inward</h5>
                                                                </div>

                                                                 <div class="modal-body">
                                                                    <form method="post" enctype="multipart/form-data">

                                                                     <div class="form-group">
                                                                         <label>Product_ID:</label>

                                                                        <select name="product_id" class="form-control" required>
                                                                         <option>select Product</option>
                                                                                     <?php 
                                                                                         $sql="select * from product";
                                                                                             $res=mysqli_query($con,$sql);
                                                                                              while($rw=mysqli_fetch_row($res))
                                                                                                      {
                                                                                                       ?>
                                                                             <option value="<?php echo $rw[0]?>"><?php echo $rw[2];?></option>
                                                                                     <?php 
                                                                                      }
                                                                                       ?>
                                                                               </select><br><br>
                                                                        </div>


                                                                           <div class="form-group">
                                                                               <label>qty</label>
                                                                               <input type="text" name="qty" class="form-control"
                                                                                  value="<?php echo $row['qty']; ?>" required>
                                                                            </div>



                                                                         <input type="submit" name="store" value="Update" class="btn btn-primary">

                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- content Ends -->
                     <?php
                    include('footer.php');
                     ?>
