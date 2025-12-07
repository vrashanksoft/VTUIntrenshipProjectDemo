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
    <!--Razor pay online library -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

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
<div style="left-margin:200px;">
	<!--Start of Products --> 
<h2 style="text-align:center"> Product Details</h2>


<table align="center">
<tr>
<?php
include('config.php');
$pid=$_GET['pid'];
$electronicp="select *from product where pid='$pid'";
$result=mysqli_query($connect,$electronicp) or die("electronicp query not executed");
if(mysqli_num_rows($result)<1)
{
    echo "<td>No Records found.</td>";
}else{
while($row=mysqli_fetch_array($result)){

?>
<form>
<td>
  <div class="card">
  <?php echo '<img src="data:pphoto/jpeg;base64,'.base64_encode($row['pphoto']).'" alt="Camera" style="width:100%" />';?>
  <h2><?php echo $row['pname'];?></h2>
  <p>Price:RS.<?php echo $row['pprice'];?></p>
  <p>Instock:<?php echo $row['instock'];?></p>
  <p>Brand:<?php echo $row['brand'];?></p>
  <p>Quantity:<?php echo $row['pqty'];?></p>
  <p>P Desc:<?php echo $row['pdesc'];?></p>
  <p>Put number of Quantity u need:<input type="text" name="qty" id="qty" width="20"/></p>
  <p>Total Price to pay:<input type="text" name="totalprice" id="totalprice" /></p>
  <?php
  $username=$_SESSION['username'];
  $cquery="select *from customer where username='$username'";
  $result1=mysqli_query($connect,$cquery);
  $row1=mysqli_fetch_array($result1);
  ?>
  <p>Address:<textarea name="address" id="address"><?php echo $row1['address'];?></textarea>
  <input type="hidden" name="pid" id="pid" value="<?php echo $row['pid'];?>"/>
  <input type="hidden" name="pname" id="pname" value="<?php echo $row['pname'];?>"/>
  <input type="hidden" name="pprice" id="pprice" value="<?php echo $row['pprice'];?>"/>
  <input type="hidden" name="username" id="username" value="<?php echo $username; ?>"/>
  
  


  <p><input type="button" name="btn" class="btn" id="btn"  style="color:red;background-color:blue;height:40px;"value="Proceed To Pay" onclick="pay_now()"/></p>
  </div>
 </td>
</form>
 <?php
}

}?>
 

</tr>
</table>
<!--end of Products --> 
<!-- Javascript code for Razor payment-->
 <script>
    function pay_now(){
        
        var pid=jQuery('#pid').val();
		var pname=jQuery('#pname').val();
        var pprice=jQuery('#pprice').val();
		var qty=jQuery('#qty').val();
		 var totalprice=jQuery('#totalprice').val();
		var username=jQuery('#username').val();
		var address=jQuery('#address').val();
        
         jQuery.ajax({
               type:'post',
               url:'payment_process.php',
               data:"pid="+pid+"&pname="+pname+"&pprice="+pprice+"&qty="+qty+"&totalprice="+totalprice+"&username="+username+"&address="+address,
               success:function(result){
                   var options = {
                        "key": "rzp_test_RoiYCb8dlYw1h6", 
                        "amount": totalprice*100, 
                        "currency": "INR",
                        "name": "VrishanksoftDemo",
                        "description": "Test Transaction",
                        "image": "https://image.freepik.com/free-vector/logo-sample-text_355-558.jpg",
                        "handler": function (response){
                           jQuery.ajax({
                               type:'post',
                               url:'payment_process.php',
                               data:"payment_id="+response.razorpay_payment_id,
                               success:function(result){
                                   window.location.href="thank_you.php";
                               }
                           });
                        }
                    };
                    var rzp1 = new Razorpay(options);
                    rzp1.open();
               }
           });
        
        
    }
</script>

<br><br><br><br><br><br><br>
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