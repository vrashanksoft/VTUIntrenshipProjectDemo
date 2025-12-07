<?php
session_start();
if(isset($_SESSION['username']))
{
  $username=$_SESSION['username'];
  include('config.php');
	$query="select name from customer where username='$username'";
  $result=mysqli_query($connect,$query) or die("Could not execute Query");
  $row=mysqli_fetch_array($result);

?>
<!DOCTYPE html>
<html>
  <head>
    <title>Seller:Seller_Home</title>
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

 </head>
  <body>
  <!-- Header -->
  <div class="header"><br>
     <img src="IMAGES/logo.png" style="border-radius:50px;"/><br>
	 <span class="text">Project Title</span>
	 <h1>
	 <i class="fa fa-user-circle" aria-hidden="true">&nbsp;&nbsp;<span style="color:yellow;font-size:15px;"><b>Welcome <?php echo $row['name']; ?> </b></span></i>
	
	    <p><a href="Customer_Profile.php">view profile</a></p>
	    <p><a href="Customer_Change_Password.php">change password</p></a>
	     <p><a href="logout.php?logout">logout</p></a>
	</h1>
        
  </div>
  <!-- END of  Header -->
  <!-- start of menu bar   -->
    <nav>
	  <ul class="menu">
        <li style="background-color:rgb(249, 244, 98); color:white;">
          <a href="Customer_Home.php" > Customer Home </a>
        </li>
        <li>
          <a href="Customer_Products.php" > Products </a>
        </li>
        
        <li>
          <a href="Customer_Orders.php" > View Orders </a>
        </li>
        <li>
          <a href="Customer_Payment_Details.php" > Payments Details </a>
        </li>
    
        <li>
          Review
          <ul class="sub-menu">
		    <li><a href="Customer_Give_Review.php"> Give Review</a></li>
            <li><a href="Customer_View_Review.php"> view Product </a></li>
          </ul>
        </li>
		 
        
      </ul>
</nav>
<!-- end of menu bar   -->
<!-- START of CONTAINER  -->
<div class="content">
	<p>Roles and responsibility of Seller</p>
    <p>*In Product Menu ,seller can add product and view product.</p>
    <P>*In View order menu seller can view order details and he can update status.</P>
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