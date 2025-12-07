<!DOCTYPE html>
<html>
<head>
<title>Project Demo::Customer Signup</title>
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
<link href="CSS/signupstyle.css" rel="stylesheet" type="text/css" media="all" />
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
  <a   href="index.html">HOME</a>
  <a href="aboutus1.html">ABOUT US</a>
  <a  href="contactus1.html">CONTACT US</a>
  
  <div  class="dropdown">
    <button  class="dropbtn" style="background-color:#8f0352">SIGNUP
     
    </button>
    <div class="dropdown-content">
      <a href="signup.html">Customer Signup</a>
      <a href="signup.html">Seller Signup</a>
     
    </div>
  </div>
<div class="dropdown">
    <button class="dropbtn">SIGNIN
     
    </button>
    <div class="dropdown-content">
      <a href="adminsignin.html">Admin Signin</a>
      <a href="customersignin.html">Customer Signin</a>
      <a href="customersignin.html">Seller Signin</a>
    </div>
  </div>  
</nav>
<!--Nav end-->
<!--Customer Signup start-->
<form action="#" method="POST" >
  <div class="container3">
    <h1>Customer Register(signup)</h1>
    <p>Please fill in this form to create an account.</p>
    <hr>
    <label><b>Username</b></label>
    <input type="text" placeholder="Enter Username" name="username" id="username" required>
	<label><b>Mobno</b></label>
    <input type="text" placeholder="Enter Mobno" name="mobno" id="mobno" required>
     <label><b>Name</b></label>
    <input type="text" placeholder="Enter Name" name="name" id="name" required>
    <label><b>Email</b></label>
    <input type="text" placeholder="Enter Email" name="email" id="email" required>
    <label><b>Address:</b></label>
     <textarea name="address" required></textarea>
     <label><b>Gender:</b></label>
     <input type="radio" name="gender" value="Male"/>Male  <input type="radio" name="gender" value="Female"/>Female
    <label><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="psw" id="psw" required>

    <label><b>Repeat Password</b></label>
    <input type="password" placeholder="Repeat Password" name="psw-repeat" id="psw-repeat" required>
    <hr>
    

    <button type="submit" class="registerbtn" name="register">Register</button>
  </div>
  
  <div class="container4 signin">
    <p>Already have an account? <a href="customersignin1.html">Sign in</a>.</p>
  </div>
</form>
<?php
if(isset($_POST['register']))
{
    include('config.php');
    $username=$_POST['username'];
    $mobno=$_POST['mobno'];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $address=$_POST['address'];
    $gender=$_POST['gender'];
    $psw=$_POST['psw'];
    $cquery="insert into customer(username,mobno,name,email,address,gender,pass) values('$username','$mobno',
    '$name','$email',' $address','$gender','$psw')";
    $result=mysqli_query($connect,$cquery) or die("cquery could not execute!");
    if($result==1)
    {
        echo '<script language="javascript">';
		echo 'alert("Customer account is created succesfully!please login and access our service.")';
		echo '</script>';

    }else{
        echo '<script language="javascript">';
		echo 'alert("Customer account is not created !please check the details.")';
		echo '</script>';

    }

}
?>
<br><br><br><br><br><br><br><br>
<!--Customer Signup end-->
<!--start of footer -->
<footer>
  <p>&copy; 2025 Project Title Demo. All rights reserved | Design by Prof.Santosh Khot(Mob-9008859518).</p>
</footer> 
<!--end of footer --> 
</body>
</html>

