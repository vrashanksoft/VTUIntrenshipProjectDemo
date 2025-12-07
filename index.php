<!DOCTYPE html>
<html>
<head>
<title>Project Demo::Home</title>
<!--
Setting logo for title bar and image size should be 50X50.
-->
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
<link href="CSS/style.css" rel="stylesheet" type="text/css" media="all" />
</head>
<body>
<!--header-->
<header>
  <a href="#" class="logo"><img src="IMAGES/logo.png"/>Online Project Demo</a>
  <div class="header-right">
  <a>Email ID:Project@gmail.com,Contact No:1234567890</a>
  </div>
</header>
<!-- end of header-->
<!--menu/navigation bar-->
<nav class="navbar">
  <a  class="active1" href="index.html">HOME</a>
  <a href="aboutus1.html">ABOUT US</a>
  <a  href="contactus1.html">CONTACT US</a>
  
  <div class="dropdown">
    <button class="dropbtn">SIGNUP
     
    </button>
    <div class="dropdown-content">
      <a href="customersignup1.html">Customer Signup</a>
      <a href="sellersignup.php">Seller Signup</a>
     
    </div>
  </div>
<div class="dropdown">
    <button class="dropbtn">SIGNIN
     
    </button>
    <div class="dropdown-content">
      <a href="adminsignin.html">Admin Signin</a>
      <a href="customersignin1.php">Customer Signin</a>
      <a href="sellersignin.php">Seller Signin</a>
    </div>
  </div>  
</nav>
<!--end of menu/navigation bar-->
<!--start of slider css -->
<div class="slideshow-container">

<div class="mySlides fade">
  <div class="numbertext">1 / 3</div>
  <img src="IMAGES/1.jpg" style="width:100%">
  <div class="text">Connecting World</div>
</div>

<div class="mySlides  fade">
  <div class="numbertext">2 / 3</div>
  <img src="IMAGES/2.jpg" style="width:100%">
  <div class="text">sale more product</div>
</div>

<div class="mySlides fade">
  <div class="numbertext">3 / 3</div>
  <img src="IMAGES/3.jpg" style="width:100%">
  <div class="text">discount starts now</div>
</div>

</div>
<br>

<div style="text-align:center">
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span> 
</div>
<script type="text/javascript" src="JS/slider.js"></script>

<!--end of slider css --> 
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
  <h1><?php echo $row['pname']?></h1>
  <p class="price">Price:RS.<?php echo $row['pprice']?></p>
  <p class="price">Instock:<?php echo $row['instock']?></p>
  <p class="price">Brand:<?php echo $row['brand']?></p>
  <p class="price">Quantity:<?php echo $row['pqty']?></p>
  <p>P Desc:<?php echo $row['pdesc']?></p>
  <p><button><a href="customersignin1.php">Buy</a></button></p>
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
  <h1><?php echo $row['pname']?></h1>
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
  <h1><?php echo $row['pname']?></h1>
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
  <h1><?php echo $row['pname']?></h1>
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
  <h1><?php echo $row['pname']?></h1>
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
<!--start of about us --> 
<section>
  <h1>About Us Page</h1>
  <p>Some text about who we are and what we do.</p>
  <p>Resize the browser window to see that this page is responsive by the way.</p>
</section>
<!--end of about us --> 
<br/><br/><br/>
<!--start of footer -->
<footer>
  <p>&copy; 2022 Project Title Demo. All rights reserved | Design by Prof.Santosh Khot(Mob-9008859518).</p>
</footer> 
<!--end of footer --> 
</body>
</html>
