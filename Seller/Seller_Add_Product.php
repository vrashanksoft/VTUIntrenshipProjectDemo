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
    <title>Seller:Seller_Add_Product</title>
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
        <li style="background-color:rgb(249, 244, 98); color:white;">
          Product
          <ul class="sub-menu">
		    <li><a href="Seller_Add_Product.php"> Add Product</a></li>
            <li><a href="Seller_View_Product.php"> view Product </a></li>
          </ul>
        </li>
        <li>
          <a href="#" > View Orders </a>
        </li>
        <li>
          <a href="#" > Payments Details </a>
        </li>
        <li>
          <a href="#" > Sales Report </a>
        </li>
        <li>
          <a href="#" > Reviews </a>
        </li>
		 
        
      </ul>
</nav>
<!-- end of menu bar   -->
<!-- START of CONTAINER  -->
<div class="content">
	
    <form action="#" method="POST" enctype="multipart/form-data">
  <div class="AddProductcontainer">
    <h2>Add Product</h2>
    <p>Please fill the Information of Product.</p>
    <hr>
    <label><b>Product Name:</b></label>
    <input type="text" placeholder="Enter Product Name" name="pname" id="pname" required>
	<label><b>Product Price:</b></label>
    <input type="text" placeholder="Enter Product Price" name="pprice" id="pprice" required>
     <label><b>Product Instock(No.S)</b></label>
    <input type="text" placeholder="Enter Product Instock(No.S)" name="pstock" id="pstock" required>
    <label><b>Brand:</b></label>
    <input type="text" placeholder="Enter Brand" name="pbrand" id="pbrand" required>
    <label><b>Product Quantity(Product weight In gram/KG):</b></label>
    <input type="text" placeholder="Enter Product Quantity(In gram/KG)" name="pquantity" id="pquantity" required>
    <label><b>Product Category:</b></label>
    <select name="pcategory" id="pcategory" ><option>Select Category</option>
    <option value="Electronics">Electronics</option>
    <option value="Cloths">Cloths</option>
    <option value="stationary">stationary</option>
    <option value="Cosmitics">Cosmitics</option>
    <option value="Grossary">Grossary</option>
    </select><br>
     <label><b>Product Photo:</b></label>
    <input type="file" placeholder="Upload product photos" name="pphoto" id="pphoto" required>
     <label><b>Product Description:</b></label>
    <textarea name="pdescription"  id="pdescription"></textarea>
    <hr>
    <button type="submit" class="btn" name="addproduct">Add Product</button>&nbsp;&nbsp;<button type="reset" class="btn" name="reset">Reset</button>
  </div>
</form>
<br><br><br><br>
</div>	
<?php
if(isset($_POST['addproduct']))
{
$pname=$_POST['pname'];
$pprice=$_POST['pprice'];
$pstock=$_POST['pstock'];
$pbrand=$_POST['pbrand'];
$pquantity=$_POST['pquantity'];
$pcategory=$_POST['pcategory'];
$image1=$_FILES['pphoto']['tmp_name'];
$imgContent=addslashes(file_get_contents($image1));
$pphoto=$_POST['pphoto'];
$pdescription=$_POST['pdescription'];
$seller_username=$_SESSION['username'];
include('config.php');
$pinsertquery="insert into product(pid,pname,pprice,instock,brand,pqty,pcategory,pphoto,pdesc,seller_username)
values('','$pname','$pprice','$pstock','$pbrand','$pquantity','$pcategory','$imgContent','$pdescription','$seller_username')";
$result=mysqli_query($connect,$pinsertquery);
if($result==1)
{
    echo "<script>";
    echo "alert('Product is Added Successfully!')";
    echo "</script>";

}else{
    echo "<script>";
    echo "alert('Product is Not Added please check informations!')";
    echo "</script>";

}




}

?>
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