<?php 
include('header.php');
?>
 <!-- content starts -->
                    <div class="main-content">
                        <!-- Begin Page Content -->
                        <div class="container-fluid px-lg-4">
                            <div class="row">
                                <div class="col-md-12 mt-lg-4 mt-4">
                                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                                        <h1 class="h3 mb-0 text-gray-800">Product Table</h1>

                                       <div style="text-align:right;">
                                            <a href="product.php">
                                                  <button type="button" style="background-color:blue; padding:10px; color:white;"> ADD </button>
                                            </a>
                                       </div>
                                       
                                    </div>


                            </div>
                        </div>
                        <!-- Begin Page Content -->


                    </div>
 <!-- content Ends -->
                    <div class="main-content pt-0">
                        <div class="inner-content">
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <div class="page-body">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-12">
                                                <div class="white_card card_height_100 mb_30">
                                                    <div class="white_card_body pt-3">
                                                        <div class="QA_section">
                                                            <table id="example" class="display" style="width:100%">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Id</th>
                                                                        <th>CId</th>
                                                                        <th>PName</th>
                                                                        <th>Desription</th>
                                                                         <th>Price</th>

                                                                        <th>Img</th>

                                                                        <th colspan='2'><center>Operation</center></th>

                                                                        <!-- <th>Update</th> -->
                                                                        <!-- <th>Delete</th> -->
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                     $sql="select * from product";


                                                                    $res=mysqli_query($con,$sql);
                                                                    while($result=mysqli_fetch_row($res))
                                                                    {
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $result[0];?></td>
                                                                          <td><?php echo $result[1];?></td>

                                                                         <td><?php echo $result[2];?></td>
                                                                         <td><?php echo $result[3];?></td>
                                                                         <td><?php echo $result[4];?></td>
                                                                        <td><?php echo "<img src='file/".$result[5]."' height='50px' width='50px'>"; ?></td>


                                                                   <td><a href="prod_update.php?id=<?php echo $result[0]; ?>">Update</a></td>
                                                                    <td><a href="pro_del.php?id=<?php echo $result[0]; ?>"> Delete</a></td>


                                                                    </tr>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                                   
                                                            </table>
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
              
<?php
include('footer.php');
?>


