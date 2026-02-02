<?php
$host="";
$user="aatapaha_hrm";
$password="V!ewyE}ls[Kn";
$dbname="aatapaha_hrm";
date_default_timezone_set("Asia/Kolkata");
//echo date("d/m/Y H:i:s");
$mysqli = new mysqli("localhost",$user,$password,$dbname);

// Check connection
if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}

?>