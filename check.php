<?php
include "config.php";
$response=array();
	$pass='123';	
	$user='aman';
	$username=mysqli_real_escape_string($mysqli,$user);
	$password=mysqli_real_escape_string($mysqli,$pass);
	$token=$_POST['token'];
	 $query = "SELECT * FROM user WHERE user_name ='$user'";  
	 echo $query;
           $result = mysqli_query($mysqli, $query);  
		  echo mysqli_num_rows($result);
		   $rows=mysqli_fetch_array($result,true);
           

echo json_encode($response);
?>