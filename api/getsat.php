<?php
$year=date('Y');  // Change the value to use different Year
$month=date('m'); // Change the value to use different month
//$month=;
$firstday = new  DateTime("$year-$month-1 0:0:0");
$first_w=$firstday->format('w'); // weekday of firstday 
$saturday1=new DateTime;
$saturday1->setDate($year,$month,7-$first_w);
echo "3nd Saturday for the Month:
	$month of Year:$year :".$saturday1->format('Y-m-d');
    echo date("Y-m-d",strtotime("2023-06-03"));
    
    if($saturday1->format('Y-m-d')==date("Y-m-d",strtotime("2023-06-03")))
    {
        echo "Yes";
    }
    else {
        echo "NO";
    }
    ?>