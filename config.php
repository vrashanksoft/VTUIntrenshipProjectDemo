<?php
   $servername='localhost';
   $username1='root';
   $password='';
   $connect=mysqli_connect($servername,$username1,$password,"vprojectdemo");
   if(!$connect)
   {
	   die('Could not Connect My sql:' .mysqli_error());
   }
   
?>