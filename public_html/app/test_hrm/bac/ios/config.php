<?php
$host="localhost";
$user="aatapaha_hrm";
$password="4j$?,G,;NF5]";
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