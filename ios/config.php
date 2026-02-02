<?php
$host="";
$user="aatapaha_hrm";
$password="4j$?,G,;NF5]";
// DB name must match imported DB (aatapaha_saashrm.sql)
$dbname="aatapaha_saashrm";
date_default_timezone_set("Asia/Kolkata");
//echo date("d/m/Y H:i:s");
$mysqli = new mysqli("localhost",$user,$password,$dbname);

// Check connection
if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}

?>