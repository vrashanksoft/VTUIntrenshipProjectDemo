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
    <title>Seller:Seller_Profile</title>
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
	     <p><a href="logout.php?logout">logout</p></a>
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
	<?php
    include('config.php');
    $username=$_SESSION['username'];
    $profilequery="select *from seller where username='$username'";
    $profileresult=mysqli_query($connect,$profilequery) or die("profile query not executed,please check!");
    $row=mysqli_fetch_array($profileresult);

    ?>
    <form action="#" method="POST" >
  <div class="AddProductcontainer">
    <centre>
    <h3>My Profile</h3>
    <p>You Can Edit the Profile.</p>
    </centre>
    <hr>
    <label><b>Username</b></label>
    <input type="text" placeholder="Enter username" name="username" id="username" value="<?php echo $row['username'];?>" readonly required>
	<label><b>Mobno</b></label>
    <input type="text" placeholder="Enter Mobno" name="mobno" id="mobno" value="<?php echo $row['mobno'];?>" required>
     <label><b>Name</b></label>
    <input type="text" placeholder="Enter Name" name="name" id="name" value="<?php echo $row['name'];?>" required>
    <label><b>Email</b></label>
    <input type="text" placeholder="Enter Email" name="email" id="email" value="<?php echo $row['email'];?>" required>
    <label><b>Brand Name</b></label>
    <input type="text" placeholder="Enter Brand Name" name="brand" id="brand" value="<?php echo $row['brandname'];?>" required>
    
     <label><b>Brand Photo</b></label>
     <img src="IMAGES/logo.png" width="50" height="50"/>
    <input type="file" placeholder="Upload shop photos" name="photo" id="phot" >
     <label><b>Address Shop</b></label>
    <textarea name="address" ><?php echo $row['address'];?></textarea>
    <hr>
    

    <center><button type="submit" class="btn" name="profileupdate">Update Profile</button></center>
  </div>
</form>
<?php
if(isset($_POST['profileupdate']))
{
include('config.php');
$username=$_POST['username'];
$mobno=$_POST['mobno'];
$name=$_POST['name'];
$email=$_POST['email'];
$brand=$_POST['brand'];
$photo=$_POST['photo'];
$address=$_POST['address'];
$updatequery="update seller set mobno='$mobno',name='$name',email='$email',brandname='$brand',photo='$photo'
,address='$address' where username='$username'";
$updateresult=mysqli_query($connect,$updatequery) or die("update query could not execute query");
if($updateresult==1)
{
    echo "<script>";
    echo "alert('Profile Updated Successfully!')";
    echo "</script>";
    
}else{
    echo "<script>";
    echo "alert('Profile Not Updated!Please Check the details.')";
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