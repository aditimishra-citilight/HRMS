<?php 
session_start();
include "config.php";
if(isset($_SESSION['userid']))
{
		header("location:dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>SmartVie</title>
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

<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCn4_765psV44oq-tGfGAV5AqbZLOcZINc"></script> 
<script type="text/javascript"> 
  var geocoder;

  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(successFunction, errorFunction);
} 
//Get the latitude and the longitude;
function successFunction(position) {
    var lat = position.coords.latitude;
    var lng = position.coords.longitude;
	//alert(lat+" "+" "+lng);
  //  codeLatLng(lat, lng)
}

function errorFunction(){
    alert("Geocoder failed");
}

  function initialize() {
    geocoder = new google.maps.Geocoder();



  }

  function codeLatLng(lat, lng) {

    var latlng = new google.maps.LatLng(lat, lng);
    geocoder.geocode({'latLng': latlng}, function(results, status) {
      if (status == google.maps.GeocoderStatus.OK) {
      console.log(results)
        if (results[1]) {
         //formatted address
         alert(results[0].formatted_address)
        //find country name
             for (var i=0; i<results[0].address_components.length; i++) {
            for (var b=0;b<results[0].address_components[i].types.length;b++) {

            //there are different types that might hold a city admin_area_lvl_1 usually does in come cases looking for sublocality type will be more appropriate
                if (results[0].address_components[i].types[b] == "administrative_area_level_1") {
                    //this is the object you are looking for
                    city= results[0].address_components[i];
                    break;
                }
            }
        }
        //city data
        alert(city.short_name + " " + city.long_name)


        } else {
          alert("No results found");
        }
      } else {
        alert("Geocoder failed due to: " + status);
      }
    });
  }
</script>
</head>
<body onload="initialize()"> 
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<form class="login100-form validate-form" method="post">
					<span class="login100-form-title p-b-26">
						
					</span>
					<span class="login100-form-title p-b-48">
						<img src="https://hrm.citilight.co/admin_assets/img/smartvielogo.png" style="width: 100px;"/>
					</span>

					<div class="wrap-input100 validate-input">
						<input class="input100" type="text" name="username">
						<span class="focus-input100" data-placeholder="User Name"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Enter password">
						<span class="btn-show-pass">
							<i class="zmdi zmdi-eye"></i>
						</span>
						<input class="input100" type="password" name="password">
						<span class="focus-input100" data-placeholder="Password"></span>
					</div>

					<div class="container-login100-form-btn">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<button class="login100-form-btn" type="submit" name="type">
								Login
							</button>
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
		//$user="aman";
		//$pass= "123";	
		$pass=$_POST['password'];	
	$user=$_POST['username'];
	$username=mysqli_real_escape_string($mysqli,$user);
	$password=mysqli_real_escape_string($mysqli,$pass);
	//$token=$_POST['token'];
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
				
				
				$_SESSION['finger_id']=$finger_id;
				$_SESSION['userid']=$userid;
				$_SESSION['fullname']=$fullname;
				$_SESSION['date_of_joining']=$date_of_joining;
				$_SESSION['gender']=$gender;
				$_SESSION['designation_name']=$designation_name;
					echo "<script>window.location='dashboard.php'</script>";
					}			
             
			   
				  
				  
				   
			    else  
           {  
                  echo "<script>alert('Username and Password not Match')</script>";
              
           }  
			   
              
            //  $response['username']=$rows['loginid'];
				

           } 
		   }		   
           else  
           {  
                 
             echo "<script>alert('Username and Password not Match')</script>";
             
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

</script>
</body>
</html>