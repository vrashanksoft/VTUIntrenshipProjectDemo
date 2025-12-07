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
<link href="CSS/customersigninstyle.css" rel="stylesheet" type="text/css" media="all" />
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
  <a  href="index.html">HOME</a>
  <a href="aboutus1.html">ABOUT US</a>
  <a  href="contactus1.html">CONTACT US</a>
  
  <div class="dropdown">
    <button class="dropbtn">SIGNUP
     
    </button>
    <div class="dropdown-content">
      <a href="customersignup1.html">Customer Signup</a>
      <a href="signup.html">Seller Signup</a>
     
    </div>
  </div>
<div class="dropdown">
    <button class="dropbtn" style="background-color:#8f0352">SIGNIN
     
    </button>
    <div class="dropdown-content">
      <a href="adminsignin.html">Admin Signin</a>
      <a href="customersignin.html">Customer Signin</a>
      <a href="customersignin.html">Seller Signin</a>
    </div>
  </div>  
</nav>
<!--end of menu/navigation bar-->
<!-- Start of sigin in content-->
 <div class="main">
		<div class="login-form">
			<h1>Customer Signin</h1>
					<div class="head">
						<img src="images/user.png" alt=""/>
					</div>
					<form action="#" method="POST">
							<input type="text"  placeholder="ENTER USERNAME" name="username" id="username"	 />
							<input type="password" placeholder="ENTER PASSWORD" name="psw" id="psw" />
							
							<div class="submit">
								<input type="submit" value="LOGIN" name="login" />
							</div>
							
						   <p><a href="customersignup1.php">want to signup? Click Here</a></p>
					</form>
		</div>
			<?php
      if(isset($_POST['login'])){
        include('config.php');
        $username=$_POST['username'];
        $psw=$_POST['psw'];
        $query="select *from customer where username='$username' and pass='$psw'";
        $result=mysqli_query($connect,$query) or die("query not executed");
        if(mysqli_num_rows($result)<1)
        {
          echo '<script language="javascript">';
		      echo 'alert("Your username and password is wrong")';
		      echo '</script>'; 
          

        }else{
          echo '<script language="javascript">';
		      echo 'alert("Login Success")';
		      echo '</script>'; 
		      session_start();
          $_SESSION['username']=$username;
          header("Location:Customer/Customer_Home.php?username=".$username);
          exit;

        }

      }

      ?>
	</div>

<!-- end of sigin in content-->
<!--start of footer -->
<footer>
  <p>&copy; 2022 Project Title Demo. All rights reserved | Design by Prof.Santosh Khot(Mob-9008859518).</p>
</footer> 
<!--end of footer --> 
</body>
</html>
