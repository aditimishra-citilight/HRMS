<?php 
session_start();
include "config.php";
if(!isset($_SESSION['userid']))
{
		header("location:index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Aatapaha Hrm</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->
<style>
.align-items-start
{
	margin:0px
}
@font-face {
    font-family: 'BebasNeueRegular';
    src: url('BebasNeue-webfont.eot');
    src: url('BebasNeue-webfont.eot?#iefix') format('embedded-opentype'),
         url('BebasNeue-webfont.woff') format('woff'),
         url('BebasNeue-webfont.ttf') format('truetype'),
         url('BebasNeue-webfont.svg#BebasNeueRegular') format('svg');
    font-weight: normal;
    font-style: normal;
}

.container {
    width: 100%;
    margin: 0 auto;
    overflow: hidden;
}

.clock {
    width: 100%;
    margin: 0 auto;
    padding: 30px;
    border: 1px solid #333;
    color: #fff;
}

#Date {
    font-family: 'BebasNeueRegular', Arial, Helvetica, sans-serif;
    font-size: 14px;
    text-align: center;
    text-shadow: 0 0 5px #00c6ff;
}

ul {
    width: 100%;
    margin: 0 auto;
    padding: 0px;
    list-style: none;
    text-align: center;
}

ul li {
    display: inline;
    font-size: 14px;
    text-align: center;
    font-family: 'BebasNeueRegular', Arial, Helvetica, sans-serif;
    text-shadow: 0 0 5px #00c6ff;
}

#point {
    position: relative;
    -moz-animation: mymove 1s ease infinite;
    -webkit-animation: mymove 1s ease infinite;
    padding-left: 10px;
    padding-right: 10px;
}

/* Simple Animation */
@-webkit-keyframes mymove {
    0% {opacity: 1.0;
    text-shadow: 0 0 20px #00c6ff;
}

50% {
    opacity: 0;
    text-shadow: none;
}

100% {
    opacity: 1.0;
    text-shadow: 0 0 20px #00c6ff;
}	
}

@-moz-keyframes mymove {
    0% {
        opacity: 1.0;
        text-shadow: 0 0 20px #00c6ff;
    }

    50% {
        opacity: 0;
        text-shadow: none;
    }

    100% {
        opacity: 1.0;
        text-shadow: 0 0 20px #00c6ff;
    };
}
</style>

</head>
<body onload="initialize()"> 
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				
					
					<div id="dvMap" style="width: 100%;height:200px;">
</div
					<div style="margin-top:15px;border:1px #ddd solid">
		<div class="row align-items-start">
    <div class="col-12" style="text-align:center;background-color: #b3b3b3;
    color: #fff;padding:5px">	
     <?php echo date("j F Y"); ?>
    </div>
   </div>
   <div>
  <div class="row align-items-start"style=";background-color: #000;color:#fff;width:100%">
     <div class="col-12">
	
						
  <ul>
      <li id="hours"></li>
      <li id="point">:</li>
      <li id="min"></li>
      <li id="point">:</li>
      <li id="sec"></li>
  </ul>

						
					</div>
				</div>
</div>				
				<div class="row align-items-start"style=";width:100%">
					 <div class="col-12">
					 <form class="login100-form validate-form" method="post">
     	<div class="container-login100-form-btn">
						<input type="hidden" name="lat" id="lat"/>
						<input type="hidden" name="long" id="long"/>
						<input type="hidden" name="address" id="addressfull"/>
						<p id="address"></p>
						<?php
							if(isset($_GET['w']))
							{ 
						?>
								<div class="wrap-login100-form-btn">
						
							<div class="login100-form-bgbtn"></div>
							<button class="login100-form-btn" type="submit" name="wfh">
								Confirm
							</button>

						</div>
							<?php
							}
							else {
						?>
						<div class="wrap-login100-form-btn">
						
							<div class="login100-form-bgbtn"></div>
							<button class="login100-form-btn" type="submit" name="type">
								Confirm
							</button>

						</div>
						
							<?php
							}
							?>
					
    </div>
 </form>
  </div>

  </div>
			
					<!--<div class="text-center p-t-115">
						<span class="txt1">
							Don’t have an account?
						</span>

						<a class="txt2" href="#">
							Sign Up
						</a>
					</div>-->
				</form>
			</div>
		</div>
	</div>
	

	<div id="dropDownSelect1"></div>
	
<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>
	<?php 
	if(isset($_POST['type']))
{
		$finger_id=$_SESSION['finger_id'];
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
				 echo "<script>window.location='dashboard.php'</script>";
				 }
				 else {
				  echo "<script>alert('error')</script>";
				 }
}
if(isset($_POST['wfh']))
{
		$finger_id=$_SESSION['finger_id'];
	$in_time=date("Y-m-d 09:30:00");
	$out_time=date("Y-m-d 18:30:00");
	$date=date("Y-m-d");
	$lat=$_POST['lat'];
	$long=$_POST['long'];
	$address=$_POST['address'];
	 $emp_query_select = "SELECT * FROM `employee` WHERE 	finger_id ='$finger_id' and  status=1";  
				 $emp_result_s = mysqli_query($mysqli, $emp_query_select); 
				 if(mysqli_num_rows($emp_result_s)>0)
				 {
	 $emp_query = "insert into employee_attendance (finger_print_id,in_out_time,remote)values('$finger_id','$in_time',1)";  
	 $emp_query1 = "insert into employee_attendance (finger_print_id,in_out_time,remote)values('$finger_id','$out_time',1)";  
					 
				 $emp_result = mysqli_query($mysqli, $emp_query); 
				 $emp_result1 = mysqli_query($mysqli, $emp_query1); 
				 
				 $emp_location= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address) values('$finger_id','$in_out_time','$date','$lat','$long','$address')";  
				 $emp_location1= "insert into geolocation  (userid,`punhtime`,date,lat,lon,address) values('$finger_id','$in_out_time','$date','$lat','$long','$address')";  
				 // echo $emp_location;
				 $emp_result_loc = mysqli_query($mysqli, $emp_location); 
				 $emp_result_loc1 = mysqli_query($mysqli, $emp_location1); 
				 echo "<script>window.location='dashboard.php'</script>";
				 }
				 else {
				  echo "<script>alert('error')</script>";
				 }
}
	?>
<script>
var isMobile = {
    Android: function() {
        return navigator.userAgent.match(/Android/i);
    },
    BlackBerry: function() {
        return navigator.userAgent.match(/BlackBerry/i);
    },
    iOS: function() {
        return navigator.userAgent.match(/iPhone|iPad|iPod/i);
    },
    Opera: function() {
        return navigator.userAgent.match(/Opera Mini/i);
    },
    Windows: function() {
        return navigator.userAgent.match(/IEMobile/i);
    },
    any: function() {
        return (isMobile.Android() || isMobile.BlackBerry() || isMobile.iOS() || isMobile.Opera() || isMobile.Windows());
    }
};
/* if the device is not ios hide the download button */
if(!isMobile.iOS()){
 
       $('.limiter').css("display", "none");
};
$(document).ready(function() {
// Create two variable with the names of the months and days in an array
var monthNames = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ]; 
var dayNames= ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"]

// Create a newDate() object
var newDate = new Date();
// Extract the current date from Date object
newDate.setDate(newDate.getDate());
// Output the day, date, month and year   
$('#Date').html(dayNames[newDate.getDay()] + " " + newDate.getDate() + ' ' + monthNames[newDate.getMonth()] + ' ' + newDate.getFullYear());

setInterval( function() {
	// Create a newDate() object and extract the seconds of the current time on the visitor's
	var seconds = new Date().getSeconds();
	// Add a leading zero to seconds value
	$("#sec").html(( seconds < 10 ? "0" : "" ) + seconds);
	},1000);
	
setInterval( function() {
	// Create a newDate() object and extract the minutes of the current time on the visitor's
	var minutes = new Date().getMinutes();
	// Add a leading zero to the minutes value
	$("#min").html(( minutes < 10 ? "0" : "" ) + minutes);
    },1000);
	
setInterval( function() {
	// Create a newDate() object and extract the hours of the current time on the visitor's
	var hours = new Date().getHours();
	// Add a leading zero to the hours value
	$("#hours").html(( hours < 10 ? "0" : "" ) + hours);
    }, 1000);	
});
</script>

<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?sensor=false&key=AIzaSyCn4_765psV44oq-tGfGAV5AqbZLOcZINc"></script>
<script type="text/javascript">
var lati,longi;
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function (p) {
        var LatLng = new google.maps.LatLng(p.coords.latitude, p.coords.longitude);
			document.getElementById('lat').value=p.coords.latitude;
			document.getElementById('long').value=p.coords.longitude;
			lati=p.coords.latitude;
			longi=p.coords.longitude;
			var geocoder = geocoder = new google.maps.Geocoder();
            geocoder.geocode({ 'latLng': LatLng }, function (results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    if (results[1]) {
                       // alert("Location: " + results[1].formatted_address);
					   document.getElementById('address').innerHTML=results[1].formatted_address;
					   document.getElementById('addressfull').value=results[1].formatted_address;
                    }
                }
            });
        var mapOptions = {
            center: LatLng,
            zoom: 16,
            mapTypeId: google.maps.MapTypeId.ROADMAP
        };
        var map = new google.maps.Map(document.getElementById("dvMap"), mapOptions);
			var marker = new google.maps.Marker({
				position: LatLng,
				map: map,
            title: "<div style = 'height:60px;width:200px'><b>Your location:</b><br />Latitude: " + p.coords.latitude + "<br />Longitude: " + p.coords.longitude
        });
        google.maps.event.addListener(marker, "click", function (e) {
            var infoWindow = new google.maps.InfoWindow();
            infoWindow.setContent(marker.title);
            infoWindow.open(map, marker);
        });
    });
} else {
    alert('Geo Location feature is not supported in this browser.');
}


</script>

<?php 

function getaddress($lat,$lng)
{
$url = 'http://maps.googleapis.com/maps/api/geocode/json?latlng='.trim($lat).','.trim($lng).'&sensor=false&key=AIzaSyCn4_765psV44oq-tGfGAV5AqbZLOcZINc';
$json = @file_get_contents($url);
$data=json_decode($json);
$status = $data->status;
if($status=="OK")
return $url;
else
return $url;
}
?>
</body>
</html>