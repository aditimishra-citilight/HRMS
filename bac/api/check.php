<?php 
include "config.php";
// $range= distance(28.5057185,77.0881036, 28.509634, 77.117176, "N");
// $rangeinmeters=1000*$range;
// echo $rangeinmeters;
// if($rangeinmeters<=200)
// {
	// echo "in range";
// }
// else {
	// echo "not range";
// }

	// function distance($lat1, $lon1, $lat2, $lon2, $unit) {
  // if (($lat1 == $lat2) && ($lon1 == $lon2)) {
    // return 0;
  // }
  // else {
    // $theta = $lon1 - $lon2;
    // $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    // $dist = acos($dist);
    // $dist = rad2deg($dist);
    // $miles = $dist * 60 * 1.1515;
	echo $miles;
    // $unit = strtoupper($unit);

    // if ($unit == "K") {
      // return ($miles * 1.609344);
    // } else if ($unit == "N") {
      // return ($miles * 0.8684);
    // } else {
      // return $miles;
    // }
  // }
// }

$finger_id=29;

//$finger_id=$_POST['finger_id'];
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
		echo $rows_in['intime'];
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
				$response['out'];
				$response['in']=null;
				$response['inaddress'];
				$response['outaddress'];
			}
echo json_encode($response);
?>