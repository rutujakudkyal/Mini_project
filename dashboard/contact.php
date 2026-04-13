<?php 
include('header.php');

if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST['store']))
{   
    $name = $_POST['coname'];
    $email = $_POST['email'];
    $message = $_POST['msg'];


    $sql = "INSERT INTO contact (coname,email, msg) VALUES ('$name','$email', '$message')";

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
                                        <h1 class="h3 mb-0 text-gray-800">Contact</h1>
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
                                                                    <h5 class="modal-title text_white">Contact</h5>
                                                                </div>

                                                                 <div class="modal-body">
                                                                  <form method="post" enctype="multipart/form-data">
                                                                    <div class="form-group">
                                                                        <label>Name</label>
                                                                         <input type="text" name="coname" class="form-control" placeholder="Enter name" required>
                                                                          </div>

                                                                      <div class="form-group">
                                                                        <label>Email</label>
                                                                         <input type="text" name="email" class="form-control" placeholder="Enter email" required>
                                                                          </div>

                                                                            <div class="form-group">
                                                                              <label>message</label>
                                                                               <input type="text" name="msg" class="form-control" placeholder="Enter message" required>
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
