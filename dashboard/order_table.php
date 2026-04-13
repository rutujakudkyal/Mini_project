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
                                        <h1 class="h3 mb-0 text-gray-800">Order Detail Table</h1>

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
                                                    <div class="white_card_body pt-3" style="padding:40px; min-height:600px;">
                                                        <div class="QA_section">
                                                            <table id="example" class="display" style="width:100%">
                                                                <thead>
                                                                    <tr>
                                                                       <th>Order_ID</th>
                                                                       <th>Bill_ID</th>
                                                                       <th>Product_ID</th>
                                                                       <th>Product_Name</th>
                                                                       <th>Price</th>
                                                                       <th>Quantity</th>
                                                                       <th>Total</th>
                                                                       <th>Operation</th>

                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $sql="select * from bill_detail";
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
                                                                      <td><?php echo $result[5];?></td>
                                                                      <td><?php echo $result[6];?></td>


                                                                     <td><a href="order_del.php?id=<?php echo $result[0]; ?>"> Delete</a></td>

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


