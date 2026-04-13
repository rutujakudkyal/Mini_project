<?php
include('header.php');

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Contact ID");
}
$id = intval($_GET['id']);

$sql1 = "SELECT * FROM contact WHERE id = $id";
$res  = mysqli_query($con, $sql1);
$row  = mysqli_fetch_assoc($res);

if (isset($_POST['store'])) {

    $email  = $_POST['email'];
    $msg  = $_POST['msg'];


    $sql = "UPDATE contact SET
            email='$email',
            msg='$msg'
            WHERE id=$id";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Record Updated'); window.location='contact_table.php';</script>";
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
                                                                    <h5 class="modal-title text_white">contact</h5>
                                                                </div>

                                                                 <div class="modal-body">
                                                                    <form method="post" enctype="multipart/form-data">



                                                                           <div class="form-group">
                                                                               <label>email</label>
                                                                               <input type="text" name="email" class="form-control"
                                                                                  value="<?php echo $row['email']; ?>" required>
                                                                            </div>

                                                                            <div class="form-group">
                                                                                 <label>Message</label>
                                                                                 <input type="text" name="msg" class="form-control"
                                                                                     value="<?php echo $row['msg']; ?>" required>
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
