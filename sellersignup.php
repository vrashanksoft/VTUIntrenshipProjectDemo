<!DOCTYPE html>
<html>
<head>
<title>Project Demo::Seller Signup</title>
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
<script>
// FORM VALIDATION
function validateForm() {

    let username = document.getElementById("username").value.trim();
    let mobno = document.getElementById("mobno").value.trim();
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let brand = document.getElementById("brand").value.trim();
    let psw = document.getElementById("psw").value.trim();
    let psw_repeat = document.getElementById("psw-repeat").value.trim();
    let photo = document.getElementById("photo").value;
    let address = document.getElementsByName("address")[0].value.trim();

    // Username
    if (username.length < 3) {
        alert("Username must be at least 3 characters.");
        return false;
    }

    // Mobile number
    let mobPattern = /^[0-9]{10}$/;
    if (!mobPattern.test(mobno)) {
        alert("Enter a valid 10-digit mobile number.");
        return false;
    }

    // Name
    if (name.length < 3) {
        alert("Name must be at least 3 characters.");
        return false;
    }

    // Email validation
    let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    // Brand name
    if (brand.length < 2) {
        alert("Brand name must be at least 2 characters.");
        return false;
    }

    // Password validation
    if (psw.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }

    // Password match
    if (psw !== psw_repeat) {
        alert("Passwords do not match!");
        return false;
    }

    // Photo upload validation
    if (photo === "") {
        alert("Please upload your Brand/Shop photo.");
        return false;
    }

    // Address
    if (address.length < 5) {
        alert("Address must be at least 5 characters.");
        return false;
    }

    return true; // If all validations pass
}
</script>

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
<form action="#" method="POST" onsubmit="return validateForm()" >
  <div class="container3">
    <h1>Seller Register(signup)</h1>
    <p>Please fill in this form to create an account.</p>
    <hr>
    <label><b>Username</b></label>
    <input type="text" placeholder="Enter username" name="username" id="username" required>
	<label><b>Mobno</b></label>
    <input type="text" placeholder="Enter Mobno" name="mobno" id="mobno" required>
     <label><b>Name</b></label>
    <input type="text" placeholder="Enter Name" name="name" id="name" required>
    <label><b>Email</b></label>
    <input type="text" placeholder="Enter Email" name="email" id="email" required>
    <label><b>Brand Name</b></label>
    <input type="text" placeholder="Enter Brand Name" name="brand" id="brand" required>
    <label><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="psw" id="psw" required>

    <label><b>Repeat Password</b></label>
    <input type="password" placeholder="Repeat Password" name="psw-repeat" id="psw-repeat" required>
     <label><b>Brand Photo</b></label>
    <input type="file" placeholder="Upload shop photos" name="photo" id="photo" required>
     <label><b>Address Shop</b></label>
    <textarea name="address" ></textarea>
    <hr>
    

    <button type="submit" class="registerbtn" name="register">Register</button>
  </div>
  
  <div class="container4 signin">
    <p>Already have an account? <a href="sellersignin.html">Sign in</a>.</p>
  </div>
</form>
<?php

if(isset($_POST['register'])){
include('config.php');
$username=$_POST['username'];
$mobno=$_POST['mobno'];
$name=$_POST['name'];
$email=$_POST['email'];
$brand=$_POST['brand'];
$psw=$_POST['psw'];
$image=$_POST['photo'];
$imgContent=addslashes(file_get_contents($image));
$address=$_POST['address'];
$query="insert into seller(username,mobno,name,email,brandname,password,photo,address) 
values('$username','$mobno','$name','$email','$brand','$psw','$image','$address')";
$result=mysqli_query($connect,$query);
if($result==1)
	{
		echo '<script language="javascript">';
		echo 'alert("Seller account is created succesfully")';
		echo '</script>';
   
	}
	else
	{
		echo '<script language="javascript">';
		echo 'alert("Seller account is not created succesfully!Please check the Details!")';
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

