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
    <title>Seller:Seller_View_Product</title>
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
    <link rel="stylesheet" href="CSS/Seller_View_Product_Style.CSS"/>

 </head>
  <body>
  <!-- Header -->
  <div class="header"><br>
     <img src="IMAGES/logo.png" style="border-radius:50px;"/><br>
	 <span class="text">Project Title</span>
	 <h1>
	 <i class="fa fa-user-circle" aria-hidden="true">&nbsp;&nbsp;<span style="color:yellow;font-size:15px;"><b>Welcome <?php echo $row['name']; ?></b></span></i>
	
	    <p><a href="seller_Profile.php">view profile</a></p>
	    <p><a href="Seller_Change_Password.php">change password</p></a>
	     <p><a href="logout.php?logout">logout</p></a>
	</h1>
        
  </div>
  <!-- END of  Header -->
  <!-- start of menu bar   -->
    <nav>
	  <ul class="menu">
        <li>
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
          <a href="Seller_Orders.html" > View Orders </a>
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
<div class="">
	<br>

  <div class="container3">
    <center>
    <h2 style="color:purple;">Product Details</h2>
    <p>Please see the product details you can delete or update(price,quantity,Instock,Photo etc) of product.</p>
	</center>
    <hr>
	<table>
  <tr>
    <th></th>
    <th>P.ID</th>
    <th>P.Name</th>
    <th>P.Price</th>
    <th>P.Instcok</th>
	<th>Brand</th>
	<th>P.Quantity</th>
    <th>P.Category</th>
    <th>P.Photo</th>
    <th>P.Desc.</th>
    <th>Delete</th>
    <th>Update</th>	
  </tr>
  <?php
   include('config.php');
   $username=$_SESSION['username'];
   $productquery="select *from product where seller_username='$username'";
   $productresult=mysqli_query($connect,$productquery) or die("product not viewed ,please check!");
   if(mysqli_num_rows($productresult)<1)
   {
    ?>
    <tr><td>No Record found.</td></tr>
    <?php
   }else{
    while($row=mysqli_fetch_array($productresult))
    {

  ?>
<form action="#" method="post">
  <tr>
    <td><input type="hidden" name="pid" value="<?php echo $row['pid'];?>" style="width:50px;"/></td>
    <td><?php echo $row['pid'];?></td>
    <td><?php echo $row['pname'];?></td>
    <td><input type="text" name="pprice" style="width:50px;"value="<?php echo $row['pprice'];?>"/></td>
    <td><input type="text" name="instock" style="width:50px;" value="<?php echo $row['instock'];?>"/></td>
	<td><?php echo $row['brand'];?></td>
	<td><?php echo $row['pqty'];?></td>
    <td><?php echo $row['pcategory'];?></td>
    <td><?php echo '<img src="data:pphoto/jpeg;base64,'.base64_encode($row['pphoto']).'" width="40" height="40" />';?></td>
    <td><?php echo $row['pdesc'];?></td>
    <td><input type="submit" name="delete" value="Delete"/></td>
     <td><input type="submit"  name="update" value="Update"/></td>	
  </tr>
  </form>
  <?php
    }
    }
  ?>
  <?php
  if(isset($_POST['update']))
  {
    $pid=$_POST['pid'];
   $pprice=$_POST['pprice'];
   $instock=$_POST['instock'];
   $username=$_SESSION['username'];
   include('config.php');
   $updatequery="update product set pprice='$pprice',instock='$instock' where pid='$pid' and seller_username='$username'";
   $result=mysqli_query($connect,$updatequery) or die("could not execute update query");
   if($result==1)
   {
    echo "<script>
        alert('Product is Updated Successfully!');
        window.location.href = 'Seller_View_Product.php';
      </script>";
    

   }else{
    echo "<script>
        alert('Product is Not Updated please check informations!');
        window.location.href = 'Seller_View_Product.php';
      </script>";
    

   }

  }
if(isset($_POST['delete']))
{
  $pid=$_POST['pid'];
  $username=$_SESSION['username'];
  include('config.php');
  $deletequery="delete from product where pid='$pid' and seller_username='$username'";
  $result=mysqli_query($connect,$deletequery) or die("delete could not execute");
  if($result==1)
  {
       echo "<script>
        alert('Product is Deleted Successfully!');
        window.location.href = 'Seller_View_Product.php';
      </script>";
    

  }else{
    echo "<script>
        alert('Product is Not Deleted please check informations!');
        window.location.href = 'Seller_View_Product.php';
      </script>";

  }


}
  ?>
</table>
  </div>
  <br><br>
  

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