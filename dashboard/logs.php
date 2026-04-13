<?php 
// include('header.php');
session_start();
if(isset($_POST['btn']))
{
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="select count(id) from registration where email='$email' and pass='$password'";
    $res=mysqli_query($con,$sql);
    $row=mysqli_fetch_row($res);
   
    if($row[0]==1)
    {
        $_SESSION['email']=$email;
        // echo $email;
        // exit();
       echo "<script>alert('Login Succeesfully...');
        window.location.href='index.php';</script>";
    }
    else
    {
      echo "<script>alert('Login Failed...');
        window.location.href='registration.php';</script>";  
        mysqli_error($con);
    }
}

?>

                <!-- content starts -->
                     <!-- <div class="main-content">  
                          Begin Page Content 
                        <div class="container-fluid px-lg-4">
                            <div class="row">
                                <div class="col-md-12 mt-lg-4 mt-4">
                                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                                        <h1 class="h3 mb-0 text-gray-800">Login</h1>
                                    </div>
                                </div>
                            </div>
                        </div>-->
                        <!-- Begin Page Content -->
                        <!-- <div class="inner-content">
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <div class="page-body">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-12">
                                                <div class="white_box mb_30">
                                                    <div class="row justify-content-center">
                                                        <div class="col-lg-6">-->
                                                            <!-- sign_in  -->
                                                            <div class="modal-content cs_modal">
                                                                <div class="modal-header justify-content-center theme_bg_1">
                                                                    <h5 class="modal-title text_white"  align="center">Log in</h5>
                                                                </div>
                                                                <div class="modal-body">
                                                                     <form method="POST">

                                                                            <div class="form-group">
                                                                                <label>Email</label>
                                                                                <input type="text" class="form-control" name="email"
                                                                                       placeholder="Enter your email" required>
                                                                            </div>

                                                                            <div class="form-group">
                                                                                   <label>Password</label>
                                                                                   <input type="password" class="form-control" name="password"
                                                                                    placeholder="Enter your Password" required>
                                                                            </div>

                                                                               <div class="form-group">
                                                                                    <!-- <input type="submit" value="Login" name="btn" class="btn btn-primary"> -->
                                                                                    <center><button type="submit" value="Login" name="btn" class="btn btn-primary">Login</button></center>
                                                                                    <br><br>
                                                                                    <a href="registration.php">New User? Register</a>

                                                                              </div>


                                                                        <!-- <p>Need an account? <a href="register.html"> Sign Up</a></p> -->
                                                                        <!-- <div class="text-center"> 
                                                                            <a href="password.html" class="pass_forget_btn">Forget Password?</a>
                                                                        </div>-->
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


                     <!-- <?php 
                    include('footer.php');
                     ?>-->
