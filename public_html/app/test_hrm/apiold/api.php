<?php 
include "config.php";
$response=array();
$options = [
    'cost' => 10,
];

if(isset($_POST['type'])=="login")
{
		//$user="aman";
		//$pass= "123";	
		$pass=$_POST['password'];	
	$user=$_POST['username'];
	$username=mysqli_real_escape_string($mysqli,$user);
	$password=mysqli_real_escape_string($mysqli,$pass);
	$token=$_POST['token'];
	 $query = "SELECT * FROM user WHERE user_name ='$username'";  
           $result = mysqli_query($mysqli, $query);  
		  // echo mysqli_num_rows($result);
		   $rows=mysqli_fetch_array($result,true);
           if(mysqli_num_rows($result) > 0)  
           {  
			if (password_verify($password, $rows['password'])) 
			{
				
				$userid=$rows['password'];
				 $emp_query = "SELECT * FROM `employee` WHERE user_id ='$userid'";  
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 $emp_rows=mysqli_fetch_array($result,true);
				$finger_id=	$emp_rows['finger_id'];	
				 $query_app = "SELECT * FROM app_token WHERE userid ='$userid'";  
           $result_app = mysqli_query($mysqli, $query_app);  
				if(mysqli_num_rows($result) > 0)  
				{
					 mysqli_query($mysqli,"update  app_token set token='$token' where userid='$userid'");
			  
				}
				else 
				{
					mysqli_query($mysqli,"insert into app_token (token,userid) values('$token','$userid')");
				}
				$response['status']=1;
					
					}			
             
			   
				 
				   
			    else  
           {  
                 
              $response['status']=0;
           }  
			   
              
            //  $response['username']=$rows['loginid'];
				

           }  
           else  
           {  
                 
              $response['status']=0;
           }  

}
echo json_encode($response);


?>