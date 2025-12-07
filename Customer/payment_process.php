<?php
session_start();

if(isset($_POST['pid']) && isset($_POST['pname'])){
	
	
	$added_on=date('Y-m-d h:i:s');
    $pid=$_POST['pid'];
    $pname=$_POST['pname'];
	$pprice=$_POST['pprice'];
    $qty=$_POST['qty'];
	$totalprice=$_POST['totalprice'];
    $username=$_POST['username'];
	$address=$_POST['address'];
	$payment_id=$_POST['payment_id'];
	include('config.php');
    $uquery="select *from customer where username='$username'";
    $result=mysqli_query($connect,$uquery) or die("query not execute");
    $row=mysqli_fetch_array($result);
    $cname=$row['name'];
    $mobno=$row['mobno'];

	$query1="insert into order1(oid,odate,pid,pname,pprice,qty,totalprice,username,name,mobno,address,paymentid,orderstatus)
    values('','added_on','$pid','$pname','$pprice','$qty','$totalprice','$username','$cname','$mobno','$address','$payment_id','Pending')";
    mysqli_query($connect,$query1) or die ('could perfrom query');
   
		
}



?>