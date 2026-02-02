<?php 
include "config.php";
$work_shift_id=$_REQUEST['work_shift_id'];
$lat= $_REQUEST['lat'];
$long=$_REQUEST['long'];
$query_geo=mysqli_query($mysqli,"SELECT * FROM `work_shift` WHERE  work_shift_id='$work_shift_id'")or die(mysqli_error($mysqli));
				$geo_row=mysqli_fetch_array($query_geo);
			$shift_lat=round($geo_row['latitude'],6);
			$shift_long=round($geo_row['longitude'],6);
			$range=haversineDistance($shift_lat,$shift_long,$lat, $long);
                echo $range;

            if($range<=$geo_row['range_km'])
			{
                echo "Yes";
                
            }
            else {
                echo "No";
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
  function haversineDistance($lat1, $lon1, $lat2, $lon2) {
    // Radius of the Earth in kilometers
    $earthRadius = 6371;

    // Convert latitude and longitude from degrees to radians
    $latFrom = deg2rad($lat1);
    $lonFrom = deg2rad($lon1);
    $latTo = deg2rad($lat2);
    $lonTo = deg2rad($lon2);

    // Calculate the differences
    $latDiff = $latTo - $latFrom;
    $lonDiff = $lonTo - $lonFrom;

    // Haversine formula
    $a = sin($latDiff / 2) * sin($latDiff / 2) +
         cos($latFrom) * cos($latTo) *
         sin($lonDiff / 2) * sin($lonDiff / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    // Calculate the distance in kilometers
    $distance = $earthRadius * $c;

    return $distance;
}
?>