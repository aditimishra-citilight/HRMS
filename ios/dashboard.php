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
<style>
.align-items-start
{
	margin:0px
}
.avatar {
  vertical-align: middle;
  width: 50px;
  height: 50px;
  border-radius: 50%;
}
</style>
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
	// alert(lat+" "+" "+lng);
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
<?php
  $finger_id=$_SESSION['finger_id'];
     $img_path="https://hrm.citilight.co/uploads/employeePhoto/";
 $emp_query_select = "SELECT * FROM `employee` WHERE 	finger_id ='$finger_id' and  status=1";  
				 $emp_result_s = mysqli_query($mysqli, $emp_query_select); 
			
				$rows=mysqli_fetch_array($emp_result_s);
					
						//$response['photo']=$rows['photo'];
						
						$remote=$rows['remote'];
						$img=$img_path.$rows['photo'];
						
						
?>
<body onload="initialize()"> 
	
	<div class="limiter">
	
		<div class="container-login100">
			<div class="wrap-login100">
				<div style="float:right;background-color: #007bff;
    padding: 5px;
    border-radius: 7px;
    color: #fff;"><a href="logout.php" style="color: #fff;font-weight: bold;">Logout</a></div>
					<span class="login100-form-title p-b-26">
						
					</span>
					<span class="login100-form-title p-b-48">
						<img src="https://hrm.citilight.co/admin_assets/img/smartvielogo.png" style="width: 100px;"/>
					</span>
<div class="row align-items-start"style=";background-color: #b3b3b3;color:#fff;width:100%">
     <div class="col-12" style="text-align:center">
      Welcome , <?php echo $_SESSION['fullname']; ?>
    </div>
	<br>
     
  
  </div>
  <div class="row align-items-start">
    
	 <div class="col" style="text-align:center">
      <img src="<?php echo $img; ?>" alt="<?php echo $_SESSION['fullname']; ?>" class="avatar">
    </div>
     
  
  </div>
 
  <?php 

		$empin="SELECT min(`in_out_time`) as intime FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'"; 
		$check="SELECT * FROM `employee_attendance` where DATE(`in_out_time`)=DATE(NOW()) and `finger_print_id`='$finger_id'";;
		//echo $empin;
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
		if($rows_in['intime']==$rows_out['outtime'])
		{
			$in=$rows_in['intime'];
			$out="";
		}
		else {
			$in=$rows_in['intime'];
			$out=$rows_out['outtime'];
		}
		$inaddress=$rows_in_add['address'];
		$outaddress=$rows_out_add['address'];
			}
			else {
				
					$out=null;
					$in==null;
				$inaddress="";
				$$outaddress="";
			}

						
						
		if($in==null)
		{ ?>
			<div class="container-login100-form-btn">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<a href="checkin.php" class="login100-form-btn">
								Clock In
							</a>

						</div>
					</div>
		<?php }
		else if($out=="") {
			?>
			<div class="container-login100-form-btn" style="display:none" >
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<button class="login100-form-btn" type="submit" name="type" disabled>
								Clock In
							</button>
			</div>
			</div>
			<div class="container-login100-form-btn">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<a href="checkin.php" class="login100-form-btn">
								Clock Out
							</a>

						</div>
					</div>
		<?php }
		else {?>
		<div class="container-login100-form-btn">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<button class="login100-form-btn" type="submit" name="type" style="background-color:gray">
								Clock In
							</button>
			</div>
			</div>
			<div class="container-login100-form-btn">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<button class="login100-form-btn" type="submit" name="type" disabled style="background-color:gray">
								Clock Out
							</button>
						</div>
					</div>
					<!--<div class="container-login100-form-btn" style="display:none">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
								Work From Home
						

						</div>
					</div>-->
		<?php 
		}
				if(isset($remote))
						{
							if($in==null)
							{
						?>
						<!--<div class="container-login100-form-btn" id="wfh">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<a href="checkin.php?w=wfh" class="login100-form-btn">
								Work From Home
							</a>

						</div>
					</div>-->
		
						<?php }
						}
						?>
					
					
					<div style="margin-top:15px;border:1px #ddd solid">
		<div class="row align-items-start">
    <div class="col-12" style="text-align:center;background-color: #b3b3b3;
    color: #fff;padding:5px">	
     <?php echo date("j F Y"); ?>
    </div>
   </div>
  <div class="row align-items-start"style=";background-color: #b3b3b3;color:#fff;width:100%">
     <div class="col-5">
      Clock In
    </div>
     <div class="col-4">
     <?php if(mysqli_num_rows($query_check)>0)
			{ echo DATE("h:i:s",strtotime($rows_in['intime'])); }?>
    </div>
   <div class="col-3">
   
  
  </div>
  </div>
     
  <div class="row align-items-start"style=";width:100%">
    <div class="col-5">
      Clock Out
    </div>
    <div class="col-4">
     <?php if($rows_in['intime']!=$rows_out['outtime'])
		{ echo DATE("h:i:s",strtotime($rows_out['outtime']));
		
		}
	?>
    </div>
    <div class="col-3">
	
  
  </div>
  </div>
    <div class="row align-items-start"style=";background-color: #b3b3b3;color:#fff;width:100%">
    <div class="col-5">
      Leave Balance
    </div>
     <div class="col-4">
      
    </div>
   <div class="col-3">
   
  
  </div>
  </div>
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
// if(!isMobile.iOS()){
 
       // $('.limiter').css("display", "none");
// };

</script>
</body>
</html>