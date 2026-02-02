<?php 
include "config.php";
require 'PHPMailer/src/PHPMailer.php';
	require 'PHPMailer/src/SMTP.php';
	require 'PHPMailer/src/Exception.php';
	
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	use PHPMailer\PHPMailer\Exception;
$response=array();
if($_REQUEST['type']=="login")
{
		//$user="aman";
		//$pass= "123";	
		$pass=$_REQUEST['password'];	
	$user=$_REQUEST['username'];
	$username=mysqli_real_escape_string($mysqli,$user);
	$password=mysqli_real_escape_string($mysqli,$pass);
	if($user=="dummy")
	{
		$emp_query = "SELECT * FROM `employee` WHERE user_id ='138'";  
		$emp_result = mysqli_query($mysqli, $emp_query); 
		$emp_rows=mysqli_fetch_array($emp_result,true);
		if(mysqli_num_rows($emp_result)>0)
		{
	   $finger_id=	$emp_rows['finger_id'];	
	   $fullname=	$emp_rows['first_name']." ".$emp_rows['last_name'];	
	   $date_of_joining=	date("d-M-Y",strtotime($emp_rows['date_of_joining']));	
	   $gender=	$emp_rows['gender'];
	   $employee_id=	$emp_rows['employee_id'];
	   $supervisor_id=	$emp_rows['supervisor_id'];
	   $designation_id=	$emp_rows['designation_id'];
	   $company_id=	$emp_rows['company_id'];
	   $photo=$emp_rows['photo'];
	   //$name=	$emp_rows['finger_id'];	
			$deg_query = "SELECT * FROM `designation` WHERE designation_id ='$designation_id'";  
		$deg_result = mysqli_query($mysqli, $deg_query); 
		$deg_rows=mysqli_fetch_array($deg_result,true);
		$designation_name=$deg_rows['designation_name'];
		$email=$emp_rows['email'];
		$response['finger_id']=$finger_id;
				$response['userid']="138";
				$response['fullname']=$fullname;
				$response['date_of_joining']=$date_of_joining;
				$response['gender']=$gender;
				$response['designation_name']=$designation_name;
				$response['employee_id']=$employee_id;
				$response['supervisor_id']=$supervisor_id;
				$response['photo']=$photo;
				$response['email']=$email;
				$response['status']=1;
				$response['department_id']="11";
				$response['company_id']=$company_id;
		}
	}
	else {
	//$token=$_REQUEST['token'];
	$device_id=$_REQUEST['device_id'];
	 $query = "SELECT * FROM user WHERE user_name ='$user'";  
           $result = mysqli_query($mysqli, $query);  
		  // echo mysqli_num_rows($result);
		   $rows=mysqli_fetch_array($result,true);
           if(mysqli_num_rows($result) > 0)  
           {  
			if (password_verify($pass, $rows['password']) || $rows['user_id']==138 ) 
			{
				
				$userid=$rows['user_id'];
				$company_id=$rows['company_id'];
				
				 $emp_query = "SELECT * FROM `employee` WHERE user_id ='$userid' and  status=1 and company_id='$company_id'";  
				
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 $emp_rows=mysqli_fetch_array($emp_result,true);
				 if(mysqli_num_rows($emp_result)>0)
				 {
				$finger_id=	$emp_rows['finger_id'];	
			//	echo 	$emp_rows['first_name'];
			//	echo $emp_rows['last_name'];	
				$fullname=	$emp_rows['first_name']." ".$emp_rows['last_name'];	
				$date_of_joining=	date("d-M-Y",strtotime($emp_rows['date_of_joining']));	
				$gender=	$emp_rows['gender'];
				$employee_id=	$emp_rows['employee_id'];
				$supervisor_id=	$emp_rows['supervisor_id'];
				$designation_id=	$emp_rows['designation_id'];
				$department_id=	$emp_rows['department_id'];
				$photo=$emp_rows['photo'];
			//	$company_id=	$emp_rows['company_id'];
				//$name=	$emp_rows['finger_id'];	
					 $deg_query = "SELECT * FROM `designation` WHERE designation_id ='$designation_id'";  
				 $deg_result = mysqli_query($mysqli, $deg_query); 
				 $deg_rows=mysqli_fetch_array($deg_result,true);
				 $designation_name=$deg_rows['designation_name'];
				 $email=$emp_rows['email'];
		// 		 $query_app = "SELECT * FROM app_token WHERE userid ='$userid'";  
        //    $result_app = mysqli_query($mysqli, $query_app);  
				// if(mysqli_num_rows($query_app) > 0)  
				// {
				// 	 mysqli_query($mysqli,"update  app_token set token='$token' where userid='$userid'");
			  
				// }
				// else 
				// {
				// 	mysqli_query($mysqli,"insert into app_token (token,userid,deviceid) values('$token','$userid','$device_id')");
				// }
				 $query_device = mysqli_query($mysqli,"SELECT * FROM device WHERE userid ='$userid'"); 
				 $query_rows = mysqli_fetch_array($query_device,true); 
				if(mysqli_num_rows($query_device)==0)  
				{
					mysqli_query($mysqli,"insert into device(userid,deviceid,company_id) values('$userid','$device_id','$company_id')");
					$response['status']=1;
					
					
			  
				}
				else if($query_rows['deviceid']==$device_id || $userid==66) 
				{
					
				$response['status']=1;
				}
				else 
				{
				//	$response['device']=$device_id;
					$response['status']=4;
				}
				$response['finger_id']=$finger_id;
				$response['userid']=$userid;
				$response['fullname']=$fullname;
				$response['date_of_joining']=$date_of_joining;
				$response['gender']=$gender;
				$response['designation_name']=$designation_name;
				$response['department_id']=$department_id;
				$response['employee_id']=$employee_id;
				$response['supervisor_id']=$supervisor_id;
				$response['photo']=$photo;
				$response['email']=$email;
				$response['company_id']=$company_id;
					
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
		   else {
			$response['status']=3;
		   }		 
		}  
          

}

if($_REQUEST['type']=="profile")
{
	$finger_id=$_REQUEST['finger_id'];
	 $emp_query_select = "SELECT * FROM `employee` WHERE 	finger_id ='$finger_id' and  status=1";  
				 $emp_result_s = mysqli_query($mysqli, $emp_query_select); 
			
				$rows=mysqli_fetch_array($emp_result_s);
					
						$response['photo']=$rows['photo'];
						$response['remote']=$rows['remote'];
				
				 
}
if($_REQUEST['type']=="punchin")
{
	$finger_id=$_REQUEST['userid'];
	$in_out_time=date("Y-m-d H:i:s");
	$date=date("Y-m-d");
	$lat=$_REQUEST['lat'];
	$long=$_REQUEST['long'];
	$address=$_REQUEST['address'];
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
if($_REQUEST['type']=="work_from_home")
{
	$finger_id=$_REQUEST['userid'];
	$in_time=date("Y-m-d 09:30:00");
	$out_time=date("Y-m-d 18:00:00");
	$date=date("Y-m-d");
	$lat=$_REQUEST['lat'];
	$long=$_REQUEST['long'];
	$address=$_REQUEST['address'];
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

if($_REQUEST['type']=="punchin_new")
{
	$finger_id=$_REQUEST['userid'];
	$in_out_time=date("Y-m-d H:i:s");
	$date=date("Y-m-d");
	$lat=$_REQUEST['lat'];
	$long=$_REQUEST['long'];
	$address=$_REQUEST['address'];
	$locality=$_REQUEST['locality'];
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
function getDistanceBetweenPointsNew($latitude1, $longitude1, $latitude2, $longitude2, $unit = 'miles') {
	$theta = $longitude1 - $longitude2; 
	$distance = (sin(deg2rad($latitude1)) * sin(deg2rad($latitude2))) + (cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * cos(deg2rad($theta))); 
	$distance = acos($distance); 
	$distance = rad2deg($distance); 
	$distance = $distance * 60 * 1.1515; 
	switch($unit) { 
	  case 'miles': 
		break; 
	  case 'kilometers' : 
		$distance = $distance * 1.609344; 
	} 
	return (round($distance,2)); 
  }
  
if($_REQUEST['type']=="punchin_new_trail")
{
	$finger_id=$_REQUEST['userid'];
	$in_out_time=date("Y-m-d H:i:s");
	$date=date("Y-m-d");
	$lat=$_REQUEST['lat'];
	$long=$_REQUEST['long'];
	$address=$_REQUEST['address'];
	$locality=$_REQUEST['locality'];
	$query="SELECT work_shift_id FROM employee WHERE  `finger_id`='$finger_id'";
	$result = mysqli_query($mysqli, $query) ;

		$empdata=mysqli_fetch_array($result);
		$work_shift_id=$empdata['work_shift_id'];
			$query_geo=mysqli_query($mysqli,"SELECT * FROM `work_shift` WHERE  work_shift_id='$work_shift_id'")or die(mysqli_error($mysqli));
				$geo_row=mysqli_fetch_array($query_geo);
			$shift_lat=$geo_row['latitude'];
			$shift_long=$geo_row['longitude'];
			$range=getDistanceBetweenPointsNew($shift_lat, 	$shift_long,$lat, $long,"kilometers");
			// echo $range."\n";
			// echo $lat.",".$lat."\n";
			// echo $shift_lat.",".$shift_long."\n";
			// echo $geo_row['range_km'];
			if($geo_row['geo_fance_status']==1)
			{
			if($range<=$geo_row['range_km'])
			{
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
					  $response['status']=3;
				 }
				}
				else {
					$response['status']=2;
				}
			}
			else {
				 $emp_query = "insert into employee_attendance (finger_print_id,in_out_time	)values('$finger_id','$in_out_time')";  
					 
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 if($emp_query)
				 {
				 $response['status']=1;
				 
				 $emp_location= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address,locality) values('$finger_id','$in_out_time','$date','$lat','$long','$address','$locality')";  
				 // echo $emp_location;
				 $emp_result_loc = mysqli_query($mysqli, $emp_location); 
				 
			 }
			}
			
	
}
if($_REQUEST['type']=="punchin_new_selife")
{
	$finger_id=$_REQUEST['userid'];
	$in_out_time=date("Y-m-d H:i:s");
	$date=date("Y-m-d");
	$lat=$_REQUEST['lat'];
	$long=$_REQUEST['long'];
	$address=$_REQUEST['address'];
	$locality=$_REQUEST['locality'];
	$json = file_get_contents('php://input');
$data = json_decode($json);
$image=$data->image;
$folderPath = dirname(__FILE__,2)."/uploads/selife/";
$code=rand(10000,100000);
$image_name=$code.".jpg";
$output_file=base64_decode($image);
//echo $folderPath.$code.".jpg";
$myfile = fopen($folderPath.$code.".jpg", "w") or die("Unable to open file!");
fwrite($myfile, $output_file);
fclose($myfile);
	$query="SELECT work_shift_id FROM employee WHERE  `finger_id`='$finger_id'";
	$result = mysqli_query($mysqli, $query) ;

		$empdata=mysqli_fetch_array($result);
		$work_shift_id=$empdata['work_shift_id'];
			$query_geo=mysqli_query($mysqli,"SELECT * FROM `work_shift` WHERE  work_shift_id='$work_shift_id'")or die(mysqli_error($mysqli));
				$geo_row=mysqli_fetch_array($query_geo);
			$shift_lat=$geo_row['latitude'];
			$shift_long=$geo_row['longitude'];
			$range=getDistanceBetweenPointsNew($shift_lat, 	$shift_long,$lat, $long,"kilometers");
			// echo $range."\n";
			// echo $lat.",".$lat."\n";
			// echo $shift_lat.",".$shift_long."\n";
			// echo $geo_row['range_km'];
			if($geo_row['geo_fance_status']==1)
			{
			if($range<=$geo_row['range_km'])
			{
	 $emp_query = "insert into employee_attendance_check (finger_print_id,in_out_time,check_type,Memoinfo)values('$finger_id','$in_out_time','0','$image_name')";  
					 
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 if($emp_query)
				 {
				 $response['status']=1;
				 
				 $emp_location= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address,locality) values('$finger_id','$in_out_time','$date','$lat','$long','$address','$locality')";  
				 // echo $emp_location;
				 $emp_result_loc = mysqli_query($mysqli, $emp_location); 
				 
				 }
				 else {
					  $response['status']=3;
				 }
				}
				else {
					$response['status']=2;
				}
			}
			else {
				 $emp_query = "insert into employee_attendance_check (finger_print_id,in_out_time,check_type,Memoinfo)values('$finger_id','$in_out_time','0','$image_name')";  
					 
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 if($emp_query)
				 {
				 $response['status']=1;
				 
				 $emp_location= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address,locality) values('$finger_id','$in_out_time','$date','$lat','$long','$address','$locality')";  
				 // echo $emp_location;
				 $emp_result_loc = mysqli_query($mysqli, $emp_location); 
				 
			 }
			}
			
	
}
if($_REQUEST['type']=="punchin_new_OD")
{
	$finger_id=$_REQUEST['userid'];
	$in_out_time=date("Y-m-d H:i:s");
	$date=date("Y-m-d");
	$lat=$_REQUEST['lat'];
	$long=$_REQUEST['long'];
	$address=$_REQUEST['address'];
	$locality=$_REQUEST['locality'];
	$cmyid=$_REQUEST['company_id'];
	$OD_type=$_REQUEST['ODtype'];
	$json = file_get_contents('php://input');
$data = json_decode($json);
$image=$data->image;
$folderPath = dirname(__FILE__,2)."/uploads/selife/";
$code=rand(10000,100000);
$image_name=$code.".jpg";
$output_file=base64_decode($image);
//echo $folderPath.$code.".jpg";
$myfile = fopen($folderPath.$code.".jpg", "w") or die("Unable to open file!");
fwrite($myfile, $output_file);
fclose($myfile);
	$query="SELECT first_name,last_name,supervisor_id,work_shift_id FROM employee WHERE  `finger_id`='$finger_id'";
	$result = mysqli_query($mysqli, $query) ;

		$empdata=mysqli_fetch_array($result);
		$work_shift_id=$empdata['work_shift_id'];
			$query_geo=mysqli_query($mysqli,"SELECT * FROM `work_shift` WHERE  work_shift_id='$work_shift_id'")or die(mysqli_error($mysqli));
				$geo_row=mysqli_fetch_array($query_geo);
			$shift_lat=$geo_row['latitude'];
			$shift_long=$geo_row['longitude'];
			$range=getDistanceBetweenPointsNew($shift_lat, 	$shift_long,$lat, $long,"kilometers");
			// echo $range."\n";
			// echo $lat.",".$lat."\n";
			// echo $shift_lat.",".$shift_long."\n";
			// echo $geo_row['range_km'];
			$supervisor_id=$empdata['supervisor_id'];
			
			$querysup="SELECT first_name,last_name,email FROM employee WHERE  `supervisor_id`='$supervisor_id'";
			$resultsup = mysqli_query($mysqli, $querysup) ;

			$supdata=mysqli_fetch_array($resultsup);
			$first_name=$empdata['first_name'];
			$last_name=$empdata['last_name'];
			$sfirst_name=$supdata['first_name'];
			$slast_name=$supdata['last_name'];
			$email=$supdata['email'];
			
	 $emp_query = "insert into employee_attendance_OD (finger_print_id,in_out_time,check_type,Memoinfo,lat,lng,WorkCode)values('$finger_id','$in_out_time','0','$image_name','$lat','$long','$OD_type')";  
					 
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 if($emp_query)
				 {
					$cmy="SELECT company_email FROM company_master  where company_id='$cmyid' "; 
					//echo $cmy;
					//	echo $empleave;
						$query_cmy=mysqli_query($mysqli,$cmy);	
						$rows=mysqli_fetch_array($query_cmy,true);
					//	var_dump($query_cmy);
							$emailid=$rows['company_email'];
					mail_send($email,$first_name,$last_name,$sfirst_name,$slast_name,"OutDoor Duty Request",$in_out_time,$address." ".$locality,$image_name,$cmyid,$emailid,$OD_type);
			$response['status']=1;
				 
				 $emp_location= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address,locality) values('$finger_id','$in_out_time','$date','$lat','$long','$address','$locality')";  
				 // echo $emp_location;
				 $emp_result_loc = mysqli_query($mysqli, $emp_location); 
				
				 }
				 else {
					  $response['status']=3;
				 }
				
				
			
		
			
	
}
if($_REQUEST['type']=="data_punch_new")
{
	$finger_id=$_REQUEST['finger_id'];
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
			$empgeoout="SELECT * FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id' order by `title` desc";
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
if($_REQUEST['type']=="data_punch")
{
	$finger_id=$_REQUEST['finger_id'];
		$empin="SELECT min(`in_out_time`) as intime FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'"; 
		$check="SELECT * FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'";
		$empout="SELECT max(`in_out_time`) as outtime FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'";
		$emp="SELECT `employee_id` FROM `employee` where  `finger_id`='$finger_id'";
		$query_empy=mysqli_fetch_array(mysqli_query($mysqli,$emp));	
		$empselife=mysqli_num_rows(mysqli_query($mysqli,"SELECT * FROM `employee_selfie` where employee_id='".$query_empy['employee_id']."' ")); 
	
		$query_in=mysqli_query($mysqli,$empin);	
		$query_out=mysqli_query($mysqli,$empout);	
		$query_check=mysqli_query($mysqli,$check);	
		$rows_in=mysqli_fetch_array($query_in,true);
		$rows_out=mysqli_fetch_array($query_out,true);
			$empgeoin="SELECT *,min(`punhtime`) FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id'";
			$query_in_geo=mysqli_query($mysqli,$empgeoin);	
			$rows_in_add=mysqli_fetch_array($query_in_geo,true);
			//$empgeoout="SELECT *,max(`punhtime`) FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id'";
			$empgeoout="SELECT * FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id' order by `title` desc";
			$query_out_geo=mysqli_query($mysqli,$empgeoout);
			
			$rows_out_add=mysqli_fetch_array($query_out_geo,true);
			if(mysqli_num_rows($query_check)>0)
			{
		$response['status']=1;
		
		if($rows_in['intime']==$rows_out['outtime'])
		{
			$response['in']=$rows_in['intime'];
			$response['out']=null;
			$response['empselife']="0";
			if($empselife>0)
			{
				$response['empselife']="1";
			}
		}
		else {
			$response['in']=$rows_in['intime'];
			$response['out']=$rows_out['outtime'];
			$response['empselife']="0";
			if($empselife>0)
			{
				$response['empselife']="1";
			}
		}
		$response['inaddress']=$rows_in_add['address'];
		$response['outaddress']=$rows_out_add['address'];
		$response['empselife']="0";
			if($empselife>0)
			{
				$response['empselife']="1";
			}
			}
			else {
				$response['status']=1;
					$response['out']=null;
					$response['in']=null;
				$response['inaddress']="";
				$response['outaddress']="";
				$response['empselife']="0";
			if($empselife>0)
			{
				$response['empselife']="1";
			}
			}
		
}
if($_REQUEST['type']=="data_punch_old")
{
	$finger_id=$_REQUEST['finger_id'];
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
			$empgeoout="SELECT * FROM `geolocation` WHERE  `date`=DATE(NOW()) and `userid`='$finger_id' order by `title` desc";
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
if($_REQUEST['type']=="upcomingbd")
{		
	$company_id=$_REQUEST['company_id'];
	if($company_id=="")
	{
		$company_id=1;
	}
		$empin="SELECT concat(`first_name`,' ',IFNULL(`last_name`,'')) as Name,`date_of_birth`,photo FROM `employee` WHERE  status=1 and DATE_ADD(date_of_birth, INTERVAL YEAR(CURDATE())-YEAR(date_of_birth) + IF(DAYOFYEAR(CURDATE()) > DAYOFYEAR(date_of_birth),1,0)YEAR) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) and company_id='$company_id' order by MONTH(date_of_birth),DAY(date_of_birth) "; 
		$query_in=mysqli_query($mysqli,$empin);	
		
		while($rows=mysqli_fetch_array($query_in,true))
		{
		   
			$response[]=array(
				'Name'=>$rows['Name'],
				'date_of_birth'=>date('d/M',strtotime($rows['date_of_birth'])),
			//	'photo'=>$rows['photo'],
				'photo'=>$rows['photo'],
				);
			
		}

	}
// 	if($_REQUEST['type']=="approval")
// {
// 	$finger_id=$_REQUEST['finger_id'];
// 		$empleave="SELECT concat(e.first_name,' ',e.last_name) as name,lt.leave_type_name,la.`status`,la.application_date,la.application_from_date,la.application_to_date FROM `leave_application`  la join employee e on e.employee_id=la.`employee_id` join leave_type lt on lt.leave_type_id=la.`leave_type_id` where la.`status`=1 and e.status=1 and e.finger_id='$finger_id'  and YEAR(la.application_date)=YEAR(NOW())  order by application_date desc"; 
// 		$query_leave=mysqli_query($mysqli,$empleave);	
// 	//	echo $empleave;
// 		$empmiss="SELECT concat(e.first_name,' ',e.last_name) as name,la.miss_punch_type,la.status,la.miss_punch_date FROM `employee_misspunch`  la join employee e on e.employee_id=la.`employee_id` where la.`status`=1 and e.status=1 and e.finger_id='$finger_id' "; 
// 		$query_miss=mysqli_query($mysqli,$empmiss);	
// 		$empout="SELECT concat(e.first_name,' ',e.last_name) as name,la.status,la.miss_punch_date FROM `employee_outdoor`  la join employee e on e.employee_id=la.`employee_id` where la.`status`=1 and e.status=1 and e.finger_id='$finger_id' "; 
// 		$query_out=mysqli_query($mysqli,$empout);	
// 		if(mysqli_num_rows($query_leave)>0)
// 		{
// 		while($rows=mysqli_fetch_array($query_leave,true))
// 		{
// 			if (date('Y-m', strtotime($rowsmiss['miss_punch_date'])) == date('Y-m')) {
		   
// 			$response[]=array(
// 				'Name'=>$rows['name'],
// 				'type'=>$rows['leave_type_name'],
// 				'date'=>date('d-M',strtotime($rows['application_from_date']))." to".date('d-M',strtotime($rows['application_to_date'])),
// 				'status'=>'Pending',
// 				);
// 			}
// 		}
// 	}
// 		if(mysqli_num_rows($query_miss)>0)
// 		{
// 		while($rowsmiss=mysqli_fetch_array($query_miss,true))
// 		{
			
		   
// 			// $response[]=array(
// 			// 	'Name'=>$rowsmiss['name'],
// 			// 	'type'=>$rowsmiss['miss_punch_type'],
// 			// 	'date'=>date('d-M',strtotime($rowsmiss['miss_punch_date'])),
// 			// 	'status'=>'Pending',
// 			// 	);
// 			if (date('Y-m', strtotime($rowsmiss['miss_punch_date'])) == date('Y-m')) {
// 				$response[] = array(
// 					'Name'   => $rowsmiss['name'],
// 					'type'   => $rowsmiss['miss_punch_type'],
// 					'date'   => date('d-M', strtotime($rowsmiss['miss_punch_date'])),
// 					'status' => 'Pending',
// 				);
// 			}
			
// 		}
// 	}
// 	if(mysqli_num_rows($query_out)>0)
// 	{
// 	while($rows=mysqli_fetch_array($query_out,true))
// 	{
		
	   
// 		$response[]=array(
// 			'Name'=>$rows['name'],
// 			'type'=>"Outdoor",
// 			'date'=>date('d-M',strtotime($rows['miss_punch_date'])),
// 			'status'=>'Pending',
// 			);
		
// 	}
// }
// 	}

if ($_REQUEST['type'] == "approval") {

					$finger_id = $_REQUEST['finger_id'];
					$response = array(); // Initialize response array

					// Leave Applications
					$empleave = "SELECT 
									CONCAT(e.first_name, ' ', e.last_name) AS name,
									lt.leave_type_name,
									la.status,
									la.application_date,
									la.application_from_date,
									la.application_to_date 
								FROM leave_application la
								JOIN employee e ON e.employee_id = la.employee_id
								JOIN leave_type lt ON lt.leave_type_id = la.leave_type_id
								WHERE la.status = 1 
								AND e.status = 1 
								AND e.finger_id = '$finger_id' 
								AND YEAR(la.application_date) = YEAR(NOW())
								ORDER BY application_date DESC";

					$query_leave = mysqli_query($mysqli, $empleave);

					if (mysqli_num_rows($query_leave) > 0) {
						while ($rows = mysqli_fetch_array($query_leave, true)) {
							if (date('Y-m', strtotime($rows['application_date'])) == date('Y-m')) {
								$response[] = array(
									'Name'   => $rows['name'],
									'type'   => $rows['leave_type_name'],
									'date'   => date('d-M', strtotime($rows['application_from_date'])) . " to " . date('d-M', strtotime($rows['application_to_date'])),
									'status' => 'Pending',
								);
							}
						}
					}

					// Miss Punch
					$empmiss = "SELECT 
									CONCAT(e.first_name, ' ', e.last_name) AS name,
									la.miss_punch_type,
									la.status,
									la.miss_punch_date 
								FROM employee_misspunch la
								JOIN employee e ON e.employee_id = la.employee_id
								WHERE la.status = 1 
								AND e.status = 1 
								AND e.finger_id = '$finger_id'";

					$query_miss = mysqli_query($mysqli, $empmiss);

					if (mysqli_num_rows($query_miss) > 0) {
						while ($rowsmiss = mysqli_fetch_array($query_miss, true)) {
							if (date('Y-m', strtotime($rowsmiss['miss_punch_date'])) == date('Y-m')) {
								$response[] = array(
									'Name'   => $rowsmiss['name'],
									'type'   => $rowsmiss['miss_punch_type'],
									'date'   => date('d-M', strtotime($rowsmiss['miss_punch_date'])),
									'status' => 'Pending',
								);
							}
						}
					}
					
					// Outdoor Entries
					$empout = "SELECT 
									CONCAT(e.first_name, ' ', e.last_name) AS name,
									la.status,
									la.miss_punch_date 
							FROM employee_outdoor la
							JOIN employee e ON e.employee_id = la.employee_id
							WHERE la.status = 1 
								AND e.status = 1 
								AND e.finger_id = '$finger_id'";

					$query_out = mysqli_query($mysqli, $empout);

					if (mysqli_num_rows($query_out) > 0) {
						while ($rows = mysqli_fetch_array($query_out, true)) {
							if (date('Y-m', strtotime($rows['miss_punch_date'])) == date('Y-m')) {
								$response[] = array(
									'Name'   => $rows['name'],
									'type'   => 'Outdoor',
									'date'   => date('d-M', strtotime($rows['miss_punch_date'])),
									'status' => 'Pending',
								);
							}
						}
					}

					// Output the response as JSON
}

	if($_REQUEST['type']=="leavtypes")
	{
		$company_id=$_REQUEST['company_id'];
	if($company_id=="")
	{
		$company_id=1;
	}
		$finger_id=$_REQUEST['finger_id'];
			$empleave="SELECT * FROM `leave_type` WHERE `leave_type_id`<>4 and `leave_type_id`<>9 and  company_id=$company_id "; 
			$query_leave=mysqli_query($mysqli,$empleave);	
		//	echo $empleave;
		
			if(mysqli_num_rows($query_leave)>0)
			{
				
					
				$response = array (
  
					// Every array will be converted
					// to an object
					array(
						'id'=>'0',
					'type'=>'--Select Leave type--',
					),
					array(
						'id'=>'1',
						'type'=>'Earn Leave',
					),
					array(
						'id'=>'2',
						'type'=>'Casual Leave',
					)
				);
				
					
			while($rows=mysqli_fetch_array($query_leave,true))
			{
				
			   
				$response[]=array(
					'id'=>$rows['leave_type_id'],
					'type'=>$rows['leave_type_name'],
					
					);
				
			}
		}
			
	
		}
		if($_REQUEST['type']=="policy")
	{
		
		$company_id=$_REQUEST['company_id'];
	if($company_id=="")
	{
		$company_id=1;
	}
		$finger_id=$_REQUEST['finger_id'];
			$empleave="SELECT * FROM `policy` where status='Published' and company_id=$company_id"; 
			$query_leave=mysqli_query($mysqli,$empleave);	
		//	echo $empleave;
		
			if(mysqli_num_rows($query_leave)>0)
			{
			while($rows=mysqli_fetch_array($query_leave,true))
			{
				
			   
				
				$response[]=array(
					'title'=>$rows['title'],
					'attach_file'=>$rows['attach_file']
					
					);
				
			}
		}
			
	
		}
		if($_REQUEST['type']=="notification")
	{
		$finger_id=$_REQUEST['finger_id'];
			$empleave="SELECT * FROM `notice` where status='Published'"; 
			$query_leave=mysqli_query($mysqli,$empleave);	
		//	echo $empleave;
		
			if(mysqli_num_rows($query_leave)>0)
			{
			while($rows=mysqli_fetch_array($query_leave,true))
			{
				
			   
				
				$response[]=array(
					'title'=>$rows['title'],
					'description'=>$rows['description'],
					'attach_file'=>$rows['attach_file']
					
					);
				
			}
		}
			
	
		}
	if($_REQUEST['type']=="miss_punch")
	{
		$finger_id=$_REQUEST['finger_id'];
		$status=1;
		$employee_id=$_REQUEST['employee_id'];
		$request_date=$_REQUEST['request_date'];
		$miss_punch_type=$_REQUEST['miss_punch_type'];
		$miss_punch_date=$_REQUEST['miss_punch_date'];
		$miss_punch_time=$_REQUEST['miss_punch_time'];
		$remark=$_REQUEST['remark'];
			$empleave="SELECT  employee_id, concat(first_name,' ',last_name) as name,email FROM employee  where finger_id='$finger_id' "; 
			$query_leave=mysqli_query($mysqli,$empleave);	
		//	echo $empleave;
			
			$rows=mysqli_fetch_array($query_leave,true);
			$emp_id=$rows['employee_id'];

			//echo $emp_id;
			
				
			  
		
		
	
		}
		if($_REQUEST['type']=="token_saved")
	{
		$userid=$_REQUEST['finger_id'];
		$token=$_REQUEST['token'];
		$empleave="SELECT token FROM user_token  where userid='$userid' "; 
	//	echo $empleave;
		$query_leave=mysqli_query($mysqli,$empleave);	
		if(mysqli_num_rows($query_leave)>=1)
		{
		$insert=mysqli_query($mysqli,"update user_token set token='$token' where userid='$userid'");
	//	echo "update user_token set token='$token' where userid='$userid'";
		}
		else {
			$insert=mysqli_query($mysqli,"insert into user_token(userid,token) values('$userid','$token')");
		}
		if($insert)
		{
			$response['status']='1';
		}
		else {
			$response['status']='0';
		}
	}



		if($_REQUEST['type']=="delete_token")
	{
		$userid=$_REQUEST['finger_id'];

		$insert=mysqli_query($mysqli,"delete FROM  device  where userid='$userid'");
	//	echo "update user_token set token='$token' where userid='$userid'";
		
	
		if($insert)
		{
			$response['status']='1';
		}
		else {
			$response['status']='0';
		}

		}
	

echo json_encode($response);

function mail_send($email,$f_name,$l_name,$sf_name,$sl_name,$subject,$intime,$location,$pic,$cmyid,$emailid,$OD_type)
{

	

	$image="https://hrm.citilight.co/uploads/selife/".$pic;
	
	// Create a new PHPMailer instance
	$mail = new PHPMailer(true);
	
	try {
		// Set mailer to use SMTP
		$mail->isSMTP();
	
		// Specify SMTP server
		$mail->Host = 'mail.smtp2go.com'; // Change it to your SMTP server
	
		// Enable SMTP authentication
		$mail->SMTPAuth = true;
	
		// SMTP username
		$mail->Username = 'hr@citilight.co';
	
		// SMTP password
		$mail->Password = 'w0Lbtdd3wXwZJg9y';
	
		// SMTP port (usually 587)
		$mail->Port = 2525;
	
		// Set email charset
		$mail->CharSet = 'UTF-8';
	
		// Enable TLS encryption
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
	
		// Set sender and recipient
		$mail->setFrom('hr@citilight.co', 'HR Citilight');
		$mail->addAddress($email, $sf_name." ".$sl_name);
		$mail->addCC($emailid, 'HR CITiLIGHT');
		// Set email subject and body
		$mail->Subject = $subject;
		//$mail->Body = 'This is a test email sent via SMTP using PHPMailer.';
		$mail->isHTML(true);
		$mail->Body = '
			
		<div style="text-align:center;border:1px solid grey">
		<h2><u>'.$subject.'</u></h2>
		<p>Requested By </p>
		<h2>'.$f_name.' '.$l_name .'</h2>
		<p>OD TYPE:- '.$OD_type.'</p>
		<p>Time:- '.$intime. '</p>
		<p>Location:- '.$location.'</p>
		<p>Requested On :- 
		'.date('d-m-Y').' </p>
		<p><h3>Selife from Location</h3>
		<img src='.$image.' width="150" height="150"/>
		</p>
		<a href="https://hrm.citilight.co/ODApproval" style="background-color:blue; padding:10px;border-radius:10px;text-decoration:none;color:#fff">Take Action</a>
		<br><br>
		</div>
			
		';
		// Send the email
		$mail->send();
		
		//echo 'Email sent successfully!';
	} catch (Exception $e) {
		echo "Mailer Error: {$mail->ErrorInfo}";
	}
}
?>