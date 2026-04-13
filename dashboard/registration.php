<?php 
$con=mysqli_connect("localhost","root","","jewellary");
if(isset($_POST['btn']))
{
     $rname = $_POST['rname'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $password = $_POST['pass'];

       $sqli="select count(id) from  registration where email='$email'";
       $res=mysqli_query($con,$sqli);
       $count=mysqli_fetch_row($res);
       if($count[0]==1)
       {
        echo "<script>alert('Already Exiting....');
        window.location.href='login.php';</script>";
       }
       else
        {

            $sql = "INSERT INTO registration (rname, email, contact, pass) VALUES ('$rname', '$email', '$contact','$password')";

            if(mysqli_query($con,$sql))
            {
                echo "<script>alert('Record Inserted');
                window.location.href='login.php';</script>";
            }
            else{
                mysqli_error($con);
            }
        }
}
?>
                                                             <!DOCTYPE html>
                                                                <html>
                                                                    <head>
                                                                      <title>Registration Form</title>
                                                                  
                                                                 <style>
                                                                     body {
                                                                       margin: 0;
                                                                       padding: 0;
                                                                       height: 100vh;
                                                                       background-image: url("images/B1.jpg");

                                                                       background-size: cover;
                                                                       background-position: center;
                                                                       background-repeat: no-repeat;
                                                                       font-family: Arial, sans-serif;
                                                                     }

                                                                          .form-group{ 
                                                                               width: 350px;
                                                                               /* background: rgba(255, 255, 255, 0.9); */
                                                                               padding: 25px;
                                                                               margin: 100px auto;
                                                                               border-radius: 10px;
                                                                               box-shadow: 0px 0px 10px black;
                                                                               text-align: center;
                                                                            } 

                                                                         input {
                                                                            width: 90%;
                                                                            padding: 8px;
                                                                            margin: 8px 0;
                                                                         }

                                                                         button {
                                                                           background-color: blue;
                                                                           color: white;
                                                                           padding: 10px;
                                                                           border: none;
                                                                           width: 100%;
                                                                           cursor: pointer;
                                                                        }

                                                                         button:hover {
                                                                               background-color: darkblue;
                                                                         }
                                                               </style>
                                                             </head>
                                                             <body>

                                                        <div class="form-group">

                                                          <h2><center>Registration Form</center></h2>

                                                        <form name="f5" method="POST">

                                                          <table border="1" align="center" cellpadding="8">

                                                          <tr>
                                                              <td>Name:</td>
                                                              <td><input type="text" name="rname" required></td>
                                                          </tr>

                                                          <tr>
                                                              <td>Email:</td>
                                                              <td><input type="email" name="email" required></td>
                                                         </tr>


                                                         <tr>
                                                            <td>Contacts:</td>
                                                            <td><input type="text" name="contacts" required></td>
                                                         </tr>
                                                         
                                                         <tr>
                                                             <td>Password:</td>
                                                             <td><input type="text" name="pass" required></td>
                                                         </tr>

                                                        <tr>
                                                            <td colspan="2" align="center">
                                                             <input type="submit" value="Register" name="btn">
                                                            </td>
           
                                                        </tr>
                                                        <tr>
                                                              <td>
                                                                 <a href="login.php" style="background-color:gray;">Login</a>
                                                              </td>

                                                        </tr>
                                                       </table>
                                                     </form>
                                                    </body>
                                                  </html>
