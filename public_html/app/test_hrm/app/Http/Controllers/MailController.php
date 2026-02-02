<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Mail;

use App\Http\Requests; 
use App\Http\Controllers\Controller;

class MailController extends Controller {
 public function sendMail($name,$date,$reqdate,$purpose,$number_of_day,$email,$supervior)
{
 
$data = array("name"=>$name,"date"=>date("d-M-Y",strtotime($date)),"number_of_day"=>$number_of_day,"reqdate"=>$reqdate,"purpose"=>$purpose);
 //  $name='Nitesh';
   //$date="sss";
    // var_dump($data);
      Mail::send('mail', $data, function($message) use ($email, $name) {
         $message->to($email, $name)->cc('hr@citilight.co')->subject
            ($name.' Leave Request');
         $message->from('hr@citilight.co','HRM CITiLight');
      });
    
	  
      return "1";
   }
public function approvereject($name,$status,$frmdate,$todate,$duration,$purpose,$leave_name,$remark,$appdis,$email)
{
	$statusname;
	if($status==2)
	{
		$statusname="Approved";
	}
	else {
	$statusname="Rejected";
	}
	
 //echo $name.$status.$frmdate.$todate.$duration.$purpose.$leave_name.$remark.$appdis;
$data = array("name"=>$name,"status"=>$statusname,"frmdate"=>$frmdate,"todate"=>$todate,"duration"=>$duration,"remark"=>$remark,"purpose"=>$purpose,"leave_name"=>$leave_name,"appdis"=>$appdis);
 //  $name='Nitesh';
   //$date="sss"; 
   if($status==2)
   {
      Mail::send('approvemail', $data, function($message) use ($email, $name) {
         $message->to($email, $name)->cc('hr@citilight.co')->subject
            ($name.' Leave Request');
         $message->from('hr@citilight.co','HRM CITiLight');
      });
   }
   else {
	   Mail::send('rejectedmail', $data, function($message) use ($email, $name) {
         $message->to($email, $name)->cc('hr@citilight.co')->subject
            ($name.' Leave Request');
         $message->from('hr@citilight.co','HRM CITiLight');
      });
   }
      return "1";
   }
     public function mail_attendance_update($name,$email,$in_time,$out_time)
{
 
$data = array("name"=>$name,"date"=>date("d-M-Y",strtotime($date)),$in_time,out_time);
 //  $name='Nitesh';
   //$date="sss";
    // var_dump($data);
      Mail::send('mail', $data, function($message) use ($email, $name) {
         $message->to($email, $name)->subject
            ($name.'Attendance Updation notifiction');
         $message->from('hr@citilight.co','HRM CITiLight');
      });
    
	  
      return "1";
   }
}
