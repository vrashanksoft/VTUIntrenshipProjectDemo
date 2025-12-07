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
    <link href="CSS/style.css" rel="stylesheet" type="text/css" media="all" />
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
        <li >
          <a href="Customer_Home.php" > Customer Home </a>
        </li>
        <li style="background-color:rgb(249, 244, 98); color:white;">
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
<div class="">
	<!--Start of Products --> 
<h2 style="text-align:center">Electronics Product Details</h2>


<table>
<tr>
<?php
include('config.php');
$electronicp="select *from product where pcategory='Electronics'";
$result=mysqli_query($connect,$electronicp) or die("electronicp query not executed");
if(mysqli_num_rows($result)<1)
{
    echo "<td>No Records found.</td>";
}else{
while($row=mysqli_fetch_array($result)){

?>
<td>
  <div class="card">
  <?php echo '<img src="data:pphoto/jpeg;base64,'.base64_encode($row['pphoto']).'" alt="Camera" style="width:100%" />';?>
  <h2><?php echo $row['pname']?></h2>
  <p class="price">Price:RS.<?php echo $row['pprice']?></p>
  <p class="price">Instock:<?php echo $row['instock']?></p>
  <p class="price">Brand:<?php echo $row['brand']?></p>
  <p class="price">Quantity:<?php echo $row['pqty']?></p>
  <p>P Desc:<?php echo $row['pdesc']?></p>
  <p><button><a href="Buy.php?pid=<?php echo $row['pid']?>">Buy</a></button></p>
  </div>
 </td>
 <?php
}

}?>
 

</tr>
</table>
<!--end of Products --> 
<!--Start of Products --> 
<h2 style="text-align:center">Cloths Product Details</h2>


<table>
<tr>
<?php
include('config.php');
$electronicp="select *from product where pcategory='Cloths'";
$result=mysqli_query($connect,$electronicp) or die("electronicp query not executed");
if(mysqli_num_rows($result)<1)
{
    echo "<td>No Records found.</td>";
}else{
while($row=mysqli_fetch_array($result)){

?>
<td>
  <div class="card">
  <?php echo '<img src="data:pphoto/jpeg;base64,'.base64_encode($row['pphoto']).'" alt="Camera" style="width:100%" />';?>
  <h2><?php echo $row['pname']?></h2>
  <p class="price">Price:RS.<?php echo $row['pprice']?></p>
  <p class="price">Instock:<?php echo $row['instock']?></p>
  <p class="price">Brand:<?php echo $row['brand']?></p>
  <p class="price">Quantity:<?php echo $row['pqty']?></p>
  <p>P Desc:<?php echo $row['pdesc']?></p>
  <p><button>Buy</button></p>
  </div>
 </td>
 <?php
}
}
?>
 

</tr>
</table>
<!--end of Products -->
<!--Start of Products --> 
<h2 style="text-align:center">Stationary Product Details</h2>


<table>
<tr>
<?php
include('config.php');
$electronicp="select *from product where pcategory='stationary'";
$result=mysqli_query($connect,$electronicp) or die("electronicp query not executed");
if(mysqli_num_rows($result)<1)
{
    echo "<td>No Records found.</td>";
}else{
while($row=mysqli_fetch_array($result)){

?>
<td>
  <div class="card">
  <?php echo '<img src="data:pphoto/jpeg;base64,'.base64_encode($row['pphoto']).'" alt="Camera" style="width:100%" />';?>
  <h2><?php echo $row['pname']?></h2>
  <p class="price">Price:RS.<?php echo $row['pprice']?></p>
  <p class="price">Instock:<?php echo $row['instock']?></p>
  <p class="price">Brand:<?php echo $row['brand']?></p>
  <p class="price">Quantity:<?php echo $row['pqty']?></p>
  <p>P Desc:<?php echo $row['pdesc']?></p>
  <p><button>Buy</button></p>
  </div>
 </td>
 <?php
}
}
?>
 

</tr>
</table>
<!--end of Products -->
<!--Start of Products --> 
<h2 style="text-align:center">Cosmitics Product Details</h2>


<table>
<tr>
<?php
include('config.php');
$electronicp="select *from product where pcategory='Cosmitics'";
$result=mysqli_query($connect,$electronicp) or die("electronicp query not executed");
if(mysqli_num_rows($result)<1)
{
    echo "<td>No Records found.</td>";
}else{
while($row=mysqli_fetch_array($result)){

?>
<td>
  <div class="card">
  <?php echo '<img src="data:pphoto/jpeg;base64,'.base64_encode($row['pphoto']).'" alt="Camera" style="width:100%" />';?>
  <h2><?php echo $row['pname']?></h2>
  <p class="price">Price:RS.<?php echo $row['pprice']?></p>
  <p class="price">Instock:<?php echo $row['instock']?></p>
  <p class="price">Brand:<?php echo $row['brand']?></p>
  <p class="price">Quantity:<?php echo $row['pqty']?></p>
  <p>P Desc:<?php echo $row['pdesc']?></p>
  <p><button>Buy</button></p>
  </div>
 </td>
 <?php
}
}
?>
 

</tr>
</table>
<!--end of Products -->
<!--Start of Products --> 
<h2 style="text-align:center">Grossary Product Details</h2>


<table>
<tr>
<?php
include('config.php');
$electronicp="select *from product where pcategory='Grossary'";
$result=mysqli_query($connect,$electronicp) or die("electronicp query not executed");
if(mysqli_num_rows($result)<1)
{
    echo "<td>No Records found.</td>";
}else{
while($row=mysqli_fetch_array($result)){

?>
<td>
  <div class="card">
  <?php echo '<img src="data:pphoto/jpeg;base64,'.base64_encode($row['pphoto']).'" alt="Camera" style="width:100%" />';?>
  <h2><?php echo $row['pname']?></h2>
  <p class="price">Price:RS.<?php echo $row['pprice']?></p>
  <p class="price">Instock:<?php echo $row['instock']?></p>
  <p class="price">Brand:<?php echo $row['brand']?></p>
  <p class="price">Quantity:<?php echo $row['pqty']?></p>
  <p>P Desc:<?php echo $row['pdesc']?></p>
  <p><button>Buy</button></p>
  </div>
 </td>
 <?php
}
}
?>
 

</tr>
</table>
<!--end of Products -->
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