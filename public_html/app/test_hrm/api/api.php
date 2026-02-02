<?php 
include "config.php";
$response=array();
if($_POST['type']=="login")
{
		//$user="aman";
		//$pass= "123";	
		$pass=$_POST['password'];	
	$user=$_POST['username'];
	$username=mysqli_real_escape_string($mysqli,$user);
	$password=mysqli_real_escape_string($mysqli,$pass);
	$token=$_POST['token'];
	$device_id=$_POST['device_id'];
	 $query = "SELECT * FROM user WHERE user_name ='$user'";  
           $result = mysqli_query($mysqli, $query);  
		  // echo mysqli_num_rows($result);
		   $rows=mysqli_fetch_array($result,true);
           if(mysqli_num_rows($result) > 0)  
           {  
			if (password_verify($pass, $rows['password'])) 
			{
				
				$userid=$rows['user_id'];
				
				 $emp_query = "SELECT * FROM `employee` WHERE user_id ='$userid' and  status=1";  
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 $emp_rows=mysqli_fetch_array($emp_result,true);
				 if(mysqli_num_rows($emp_result)>0)
				 {
				$finger_id=	$emp_rows['finger_id'];	
				$fullname=	$emp_rows['first_name']." ".$emp_rows['last_name'];	
				$date_of_joining=	date("d-M-Y",strtotime($emp_rows['date_of_joining']));	
				$gender=	$emp_rows['gender'];
				$designation_id=	$emp_rows['designation_id'];
				//$name=	$emp_rows['finger_id'];	
					 $deg_query = "SELECT * FROM `designation` WHERE designation_id ='$designation_id'";  
				 $deg_result = mysqli_query($mysqli, $deg_query); 
				 $deg_rows=mysqli_fetch_array($deg_result,true);
				 $designation_name=$deg_rows['designation_name'];
				 $query_app = "SELECT * FROM app_token WHERE userid ='$userid'";  
           $result_app = mysqli_query($mysqli, $query_app);  
				if(mysqli_num_rows($query_app) > 0)  
				{
					 mysqli_query($mysqli,"update  app_token set token='$token' where userid='$userid'");
			  
				}
				else 
				{
					mysqli_query($mysqli,"insert into app_token (token,userid,deviceid) values('$token','$userid','$device_id')");
				}
				 $query_device = mysqli_query($mysqli,"SELECT * FROM device WHERE userid ='$userid'"); 
				 $query_rows = mysqli_fetch_array($query_device,true); 
				if(mysqli_num_rows($query_device)==0)  
				{
					mysqli_query($mysqli,"insert into device(userid,deviceid) values('$userid','$device_id')");
					$response['status']=1;
					
					
			  
				}
				else if($query_rows['deviceid']==$device_id) 
				{
					
				$response['status']=1;
				}
				else 
				{
					$response['status']=4;
				}
				$response['finger_id']=$finger_id;
				$response['userid']=$userid;
				$response['fullname']=$fullname;
				$response['date_of_joining']=$date_of_joining;
				$response['gender']=$gender;
				$response['designation_name']=$designation_name;
					
					}			
             
			   
				  
				  
				   
			    else  
           {  
                 
              $response['status']=0;
           }  
			   
              
            //  $response['username']=$rows['loginid'];
				

           }
                 else  
           {  
                 
              $response['status']=3;
             
           } 
		   }		   
          

}

if($_POST['type']=="profile")
{
	$finger_id=$_POST['finger_id'];
	 $emp_query_select = "SELECT * FROM `employee` WHERE 	finger_id ='$finger_id' and  status=1";  
				 $emp_result_s = mysqli_query($mysqli, $emp_query_select); 
			
				$rows=mysqli_fetch_array($emp_result_s);
					
						$response['photo']=$rows['photo'];
						$response['remote']=$rows['remote'];
				
				 
}
if($_POST['type']=="punchin")
{
	$finger_id=$_POST['userid'];
	$in_out_time=date("Y-m-d H:i:s");
	$date=date("Y-m-d");
	$lat=$_POST['lat'];
	$long=$_POST['long'];
	$address=$_POST['address'];
	 $emp_query_select = "SELECT * FROM `employee` WHERE 	finger_id ='$finger_id' and  status=1";  
				 $emp_result_s = mysqli_query($mysqli, $emp_query_select); 
				 if(mysqli_num_rows($emp_result_s)>0)
				 {
	 $emp_query = "insert into employee_attendance (finger_print_id,in_out_time	)values('$finger_id','$in_out_time')";  
					 
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 
				 $emp_location= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address) values('$finger_id','$in_out_time','$date','$lat','$long','$address')";  
				 // echo $emp_location;
				 $emp_result_loc = mysqli_query($mysqli, $emp_location); 
				 $response['status']=1;
				 }
				 else {
				  $response['status']=1;
				 }
	
}
if($_POST['type']=="work_from_home")
{
	$finger_id=$_POST['userid'];
	$in_time=date("Y-m-d 09:30:00");
	$out_time=date("Y-m-d 18:00:00");
	$date=date("Y-m-d");
	$lat=$_POST['lat'];
	$long=$_POST['long'];
	$address=$_POST['address'];
	 $emp_query_select = "SELECT * FROM `employee` WHERE 	finger_id ='$finger_id' and  status=1";  
				 $emp_result_s = mysqli_query($mysqli, $emp_query_select); 
				 if(mysqli_num_rows($emp_result_s)>0)
				 {
	 $emp_query = "insert into employee_attendance (finger_print_id,in_out_time,remote)values('$finger_id','$in_time','1')";  
	 $emp_query1 = "insert into employee_attendance (finger_print_id,in_out_time,remote)values('$finger_id','$out_time','1')";  
					 
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 $emp_result1 = mysqli_query($mysqli, $emp_query1); 
				 
				 $emp_location= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address) values('$finger_id','$in_time','$date','$lat','$long','$address')";  
				 $emp_location1= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address) values('$finger_id','$out_time','$date','$lat','$long','$address')";  
				 // echo $emp_location;
				 $emp_result_loc = mysqli_query($mysqli, $emp_location); 
				 $emp_result_loc1 = mysqli_query($mysqli, $emp_location1); 
				 $response['status']=1;
				 }
				 else {
				  $response['status']=1;
				 }
	
}
if($_POST['type']=="punchin_new")
{
	$finger_id=$_POST['userid'];
	$in_out_time=date("Y-m-d H:i:s");
	$date=date("Y-m-d");
	$lat=$_POST['lat'];
	$long=$_POST['long'];
	$address=$_POST['address'];
	$locality=$_POST['locality'];
	$query_emp=mysqli_query("SELECT * FROM `employee` WHERE  `finger_id`='$finger_id'");
	$emp_result = mysqli_query($mysqli, $query_emp);
		$emp_data=mysqli_fetch_array($emp_result,true);
		$work_shift_id=$emp_data['work_shift_id'];
			$query_geo=mysqli_query("SELECT * FROM `shift_geo` WHERE  shift_id='$work_shift_id'");
			$geo_row=mysqli_fetch_array($query_geo);
			$shift_lat=$geo_row['latitude'];
			$shift_long=$geo_row['longitude'];
			$range=distance($lat,$long,$shift_lat,$shift_long,"K");
			$rangeinmeters=1000*$range;
			
				
	 $emp_query = "insert into employee_attendance (finger_print_id,in_out_time	)values('$finger_id','$in_out_time')";  
					 
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 if($emp_query)
				 {
				 $response['status']=1;
				 
				 $emp_location= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address,locality) values('$finger_id','$in_out_time','$date','$lat','$long','$address','$locality')";  
				 // echo $emp_location;
				 $emp_result_loc = mysqli_query($mysqli, $emp_location); 
				 
				 }
				 else {
					  $response['status']=2;
				 }
			
	
}

if($_POST['type']=="data_punch_new")
{
	$finger_id=$_POST['finger_id'];
		$empin="SELECT min(`in_out_time`) as intime FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'";
		$empout="SELECT max(`in_out_time`) as outtime FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'";
		$check="SELECT * FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'";
		$query_in=mysqli_query($mysqli,$empin);	
		$query_out=mysqli_query($mysqli,$empout);	
		$rows_in=mysqli_fetch_array($query_in,true);
		$rows_out=mysqli_fetch_array($query_out,true);
		$query_check=mysqli_query($mysqli,$check);	
			$empgeoin="SELECT *,min(`punhtime`) FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id'";
			$query_in_geo=mysqli_query($mysqli,$empgeoin);	
			$rows_in_add=mysqli_fetch_array($query_in_geo,true);
			//$empgeoout="SELECT *,max(`punhtime`) FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id'";
			$empgeoout="SELECT * FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id' order by `id` desc";
			$query_out_geo=mysqli_query($mysqli,$empgeoout);	
			$rows_out_add=mysqli_fetch_array($query_out_geo,true);
			if(mysqli_num_rows($query_check)>0)
			{
		$response['status']=1;
		
		if($rows_in['intime']==$rows_out['outtime'])
		{
			$response['in']=date('h:i',strtotime($rows_in['intime']));
			$response['out']=null;
			$response['inaddress']=$rows_in_add['locality'];
			$response['outaddress']="";
		}
		else {
			$response['in']=date('h:i',strtotime($rows_in['intime']));
			$response['out']=date('h:i',strtotime($rows_out['outtime']));
			$response['inaddress']=$rows_in_add['locality'];
			$response['outaddress']=$rows_out_add['locality'];
		}
			}
		else {
				$response['status']=1;
					$response['out']=null;
					$response['in']=null;
				$response['inaddress']="";
				$response['outaddress']="";
			}
		
		
		
}
if($_POST['type']=="data_punch")
{
	$finger_id=$_POST['finger_id'];
		$empin="SELECT min(`in_out_time`) as intime FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'"; 
		$check="SELECT * FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'";
		$empout="SELECT max(`in_out_time`) as outtime FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'";
		
		$query_in=mysqli_query($mysqli,$empin);	
		$query_out=mysqli_query($mysqli,$empout);	
		$query_check=mysqli_query($mysqli,$check);	
		$rows_in=mysqli_fetch_array($query_in,true);
		$rows_out=mysqli_fetch_array($query_out,true);
			$empgeoin="SELECT *,min(`punhtime`) FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id'";
			$query_in_geo=mysqli_query($mysqli,$empgeoin);	
			$rows_in_add=mysqli_fetch_array($query_in_geo,true);
			//$empgeoout="SELECT *,max(`punhtime`) FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id'";
			$empgeoout="SELECT * FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id' order by `id` desc";
			$query_out_geo=mysqli_query($mysqli,$empgeoout);
			
			$rows_out_add=mysqli_fetch_array($query_out_geo,true);
			if(mysqli_num_rows($query_check)>0)
			{
		$response['status']=1;
		
		if($rows_in['intime']==$rows_out['outtime'])
		{
			$response['in']=$rows_in['intime'];
			$response['out']=null;
		}
		else {
			$response['in']=$rows_in['intime'];
			$response['out']=$rows_out['outtime'];
		}
		$response['inaddress']=$rows_in_add['address'];
		$response['outaddress']=$rows_out_add['address'];
			}
			else {
				$response['status']=1;
					$response['out']=null;
					$response['in']=null;
				$response['inaddress']="";
				$response['outaddress']="";
			}
		
}
	
	function distance($lat1, $lon1, $lat2, $lon2, $unit) {
  if (($lat1 == $lat2) && ($lon1 == $lon2)) {
    return 0;
  }
  else {
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $unit = strtoupper($unit);

    if ($unit == "K") {
      return ($miles * 1.609344);
    } else if ($unit == "N") {
      return ($miles * 0.8684);
    } else {
      return $miles;
    }
  }
}
	
	
	

echo json_encode($response);


?>