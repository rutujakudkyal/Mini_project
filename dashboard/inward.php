<?php 
include('header.php');

if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST['store']))
{
    $product_id = $_POST['product_id'];
    $qty=$_POST['qty'];
// insert into inward
    $sql = "INSERT INTO inward (product_id,qty) VALUES ('$product_id', '$qty')";

    if(mysqli_query($con, $sql)){
        //check if product already exists in stock table

        $check = mysqli_query($con,
            "SELECT * from stock where product_id='$product_id'"
            );

            if(mysqli_num_rows($check)> 0){
                // increase existing stock
                mysqli_query($con, 
                 "UPDATE stock SET qty=qty+ $qty where product_id= '$product_id'"
                );
            
                } 
                else {
                    // insert new stock
                mysqli_query($con, 
                "INSERT INTO stock (product_id,qty) VALUES ('$product_id', '$qty')"
                );

                }
                echo"<script>
                alert('Inward added successfully');
                window.location='inward_table.php';
                </script>";

     }else{
       echo"error!";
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
                                                                         <label>Qty</label>
                                                                          <input type="text" class="form-control" name="qty" placeholder="Enter Qty" required>
                                                                             </div>





                                                                                <div class="form-group">
                                                                                 <center><button type="submit" value="Store" name="store" class="btn btn-primary">Store</button></center>

                                                                            </div>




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

