<?php
session_start();
if(isset($_SESSION['username']))
{
  $username=$_SESSION['username'];
  include('config.php');
	$query="select name from seller where username='$username'";
  $result=mysqli_query($connect,$query) or die("Could not execute Query");
  $row=mysqli_fetch_array($result);

?>
<!DOCTYPE html>
<html>
  <head>
    <title>Seller:Seller_Change_Password</title>
    <link rel="shortcut icon" href="IMAGES/favicon.png" type="image/x-icon">
<!-- 
viewport to make your website look good on all devices.
width=device-width:Depending on width of the device it takes width.
initial-scale=1.0:sets the initial zoom level when the page is first loaded by the browser.
-->
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- 
Linking Externall css file and 
media=all :Used for all media type devices.
-->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="CSS/Seller_Home_Style.css"/>
    <link rel="stylesheet" href="CSS/Add_product_Style.css"/>

 </head>
  <body>
  <!-- Header -->
  <div class="header"><br>
     <img src="IMAGES/logo.png" style="border-radius:50px;"/><br>
	 <span class="text">Project Title</span>
	 <h1>
	 <i class="fa fa-user-circle" aria-hidden="true">&nbsp;&nbsp;<span style="color:yellow;font-size:15px;"><b>Welcome <?php echo $row['name']; ?></b></span></i>
	
	    <p><a href="Seller_Profile.php">view profile</a></p>
	    <p><a href="Seller_Change_Password.php">change password</p></a>
	     <p><a href="#">logout</p></a>
	</h1>
        
  </div>
  <!-- END of  Header -->
  <!-- start of menu bar   -->
    <nav>
	  <ul class="menu">
        <li >
          <a href="Seller_Home.php" > Seller Home </a>
        </li>
        <li >
          Product
          <ul class="sub-menu">
		    <li><a href="Seller_Add_Product.php"> Add Product</a></li>
            <li><a href="Seller_View_Product.php"> view Product </a></li>
          </ul>
        </li>
        <li>
          <a href="Seller_Orders.html" > View Orders </a>
        </li>
        <li>
          <a href="Seller_Payment_Details.html" > Payments Details </a>
        </li>
        <li>
          <a href="Seller_Sales_Report.html" > Sales Report </a>
        </li>
        <li>
          <a href="Seller_Reviews.html" > Reviews </a>
        </li>
		 
        
      </ul>
</nav>
<!-- end of menu bar   -->
<!-- START of CONTAINER  -->
<div class="content">
	
    <form action="#" method="POST" >
  <div class="AddProductcontainer">
    <centre>
    <h3>Change Password</h3>
    <p>You Can Change Password.</p>
    </centre>
    <hr>
    <label><b>Old Password:</b></label>
    <input type="password" placeholder="Enter Old Password" name="opsw" id="opsw" required/><br>
	<label><b>New Password</b></label>
    <input type="password" placeholder="Enter New Password" name="npsw" id="npsw" required>
     <label><b>Confirm Password</b></label>
    <input type="password" placeholder="Enter Confirm Password" name="cpsw" id="cpsw" required>
    
    <hr>
    

    <center><button type="submit" class="btn" name="Changepsw">Change Password</button></center>
  </div>
</form>
<?php
if(isset($_POST['Changepsw']))
    {
include('config.php');
$opsw=$_POST['opsw'];
$npsw=$_POST['npsw'];
$cpsw=$_POST['cpsw'];
$username=$_SESSION['username'];
$userquery="select password from seller where username='$username'";
$userresult=mysqli_query($connect,$userquery);
$row=mysqli_fetch_array($userresult);
$databaseopsw=$row['password'];
if($opsw==$databaseopsw){
    if($npsw==$cpsw){
        $updatequery="update seller set password='$npsw' where username='$username'";
        $result=mysqli_query($connect,$updatequery);
        if($result==1)
        {
            echo "<script>";
            echo "alert('New Password Updated Successfully!')";
            echo "</script>";
        }else{
            echo "<script>";
            echo "alert('New Password Not Updated,Please Check!')";
            echo "</script>";
        }
    }else{
            echo "<script>";
            echo "alert('New Password and confirm password are not matched ,please check!')";
            echo "</script>";
    }


}else{
            echo "<script>";
            echo "alert('Please Enter Correct Old Password!')";
            echo "</script>";

}
    }

?>
<br><br><br><br>
</div>	

<!-- END of CONTAINER  -->	
<!-- START of FOOTER  -->
<footer>
  <p>&copy; 2025 Ur project Name. All rights reserved | Design by xyz Names(Mob-1234567890).</p>
</footer> 
<!-- END  of FOOTER  -->
  </body>
</html>
<?php
}
else
{ 
 header('location:../index.html');
}
?>