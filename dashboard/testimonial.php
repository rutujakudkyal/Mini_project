<?php 
include('header.php');

if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST['store']))
{   
    $name = $_POST['name'];
    $desction = $_POST['desction'];
    $image_name = $_FILES['img']['name'];
    $image_tmp  = $_FILES['img']['tmp_name'];

    if (!empty($image_name)) {
        move_uploaded_file($image_tmp, "file/" . $image_name);
    } else {
        $image_name = "";
    }


    $sql = "INSERT INTO testimonial  (name,desction, img) VALUES ('$name','$desction', '$image_name')";

    if(mysqli_query($con, $sql)){
        echo "<script>alert('Record Inserted Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($con);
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
                                        <h1 class="h3 mb-0 text-gray-800">Testimonial </h1>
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
                                                                    <h5 class="modal-title text_white">Testimonial </h5>
                                                                </div>

                                                                 <div class="modal-body">
                                                                  <form method="post" enctype="multipart/form-data">
                                                                    <div class="form-group">
                                                                        <label>Name</label>
                                                                         <input type="text" name="name" class="form-control" placeholder="Enter name" required>
                                                                          </div>

                                                                      <div class="form-group">
                                                                        <label>desction</label>
                                                                         <input type="text" name="desction" class="form-control" placeholder="Enter desction" required>
                                                                          </div>

                                                                                 <div class="form-group">
                                                                                   <label>Image</label>
                                                                                    <input type="file" class="form-control" name="img" placeholder="Enter Image" required>
                                                                                   </div>

                                                                            <div class="form-group">
                                                                               <!-- <input type="submit" name="store" value="Store" 
                                                                                     style="background-color:blue;"
                                                                                     class="btn btn-primary">-->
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
