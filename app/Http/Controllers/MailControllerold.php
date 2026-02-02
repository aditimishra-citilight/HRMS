<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Mail;

use App\Http\Requests; 
use App\Http\Controllers\Controller;
use App\Model\CompanyMaster;

class MailController extends Controller {
 public function sendMail($name,$date,$reqdate,$purpose,$number_of_day,$email,$supervior)
{
 
$data = array("name"=>$name,"date"=>date("d-M-Y",strtotime($date)),"number_of_day"=>$number_of_day,"reqdate"=>$reqdate,"purpose"=>$purpose);
 //  $name='Nitesh';
   //$date="sss";
    // var_dump($data);
      Mail::send('mail', $data, function($message) use ($email, $name) {
         $emailcc=MailController::getcmyemail();
         $message->to($email, $name)->cc($emailcc)->subject
            ($name.' Leave Request');
         $message->from($emailcc,'Smart Vie');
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
         $emailcc=MailController::getcmyemail();
         $message->to($email, $name)->cc( $emailcc)->subject
            ($name.' Leave Request');
         $message->from( $emailcc,'Smart Vie');
      });
   }
   else {
	   Mail::send('rejectedmail', $data, function($message) use ($email, $name) {
         $emailcc=MailController::getcmyemail();
         $message->to($email, $name)->cc( $emailcc)->subject
            ($name.' Leave Request');
         $message->from( $emailcc,'Smart Vie');
      });
   }
      return "1";
   }
     public function mail_attendance_update($name,$email,$requestdate,$misspunchdate,$misspunchtime,$misspunchtype,$request)
{
 
$data = array("name"=>$name,"requestdate"=>$requestdate,"misspunchdate"=>$misspunchdate,"misspunchtime"=>$misspunchtime,"misspunchtype"=>$misspunchtype,'remark'=>$request);
 //  $name='Nitesh';
   //$date="sss";
 //var_dump($request);exit;
  //  var_dump( $emailccsend);exit;
    try{  
    Mail::send('attendanceupdate', $data, function($message) use ($email, $name) {
      $emailcc=MailController::getcmyemail();

         $message->to($email, $name)->cc($emailcc)->subject
            ('Miss punch request notifiction');
         $message->from( $emailcc,'Smart Vie');
      });
   }
   catch(\Exception $e)
   {
      var_dump($e);
   }
	  
      return "1";
   }
   public function mail_attendance_approved($name,$email,$requestdate,$misspunchdate,$misspunchtime,$misspunchtype,$remark)
   {
    
   $data = array("name"=>$name,"requestdate"=>$requestdate,"misspunchdate"=>$misspunchdate,"misspunchtime"=>$misspunchtime,"misspunchtype"=>$misspunchtype,"remark"=>$remark);
    //  $name='Nitesh';
      //$date="sss";
    //var_dump($request);exit;
         Mail::send('misspunchapprove', $data, function($message) use ($email, $name) {
            $emailcc=MailController::getcmyemail();
            $message->to($email, $name)->cc($emailcc)->subject
               ('Miss punch approved notifiction');
            $message->from($emailcc,'Smart Vie');
         });
       
        
         return "1";
      }
      public function mail_attendance_reject($name,$email,$requestdate,$misspunchdate,$misspunchtime,$misspunchtype,$remark)
      {
       
      $data = array("name"=>$name,"requestdate"=>$requestdate,"misspunchdate"=>$misspunchdate,"misspunchtime"=>$misspunchtime,"misspunchtype"=>$misspunchtype,"remark"=>$remark);
       //  $name='Nitesh';
         //$date="sss";
       //var_dump($request);exit;
            Mail::send('misspunchreject', $data, function($message) use ($email, $name) {
               $emailcc=MailController::getcmyemail();
               $message->to($email, $name)->cc($emailcc)->subject
                  ('Miss punch reject notifiction');
               $message->from($emailcc,'Smart Vie');
            });
          
           
            return "1";
         }
         public function send_outdoor($name,$email,$request_date,$miss_punch_date,$miss_punch_in_time,$miss_punch_out_time,$Location,$remarks)
         {
          
         $data = array("name"=>$name,"date"=>date("d-M-Y",strtotime($request_date)),"miss_punch_in_time"=>$miss_punch_in_time,"miss_punch_out_time"=>$miss_punch_out_time,"reqdate"=>$miss_punch_date,
         "Location"=>$Location,"reqdate"=>$request_date,"purpose"=>$remarks);
   //     var_dump( $data);exit;
        
          //  $name='Nitesh';
            //$date="sss";
             //var_dump($data);
               Mail::send('outdoormail', $data, function($message) use ($email, $name) {
                  $emailcc=MailController::getcmyemail();
                  // $message->to($email, $name)->cc('shikha.sharma@citilight.co')->subject
                  //    ($name.' Leave Request');
                  // $message->from('shikha.sharma@citilight.co','Smart Vie');
                  $message->to($email, $name)->cc($emailcc)->subject
                  ($name.' Outdoor Duty Request');
               $message->from( $emailcc,'Smart Vie');
               });
             
              
               return "1";
            }
      public function approve_out_reject($name,$email,$status,$request_date,$miss_punch_date,$miss_punch_in_time,$miss_punch_out_time,$Location,$remarks,$oremark)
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
      $data = array("name"=>$name,"status"=>$statusname,"frmdate"=>$request_date,"todate"=>$miss_punch_date,"miss_punch_in_time"=>$miss_punch_in_time,"miss_punch_out_time"=>$miss_punch_out_time,"Location"=>$Location,"remarks"=>$remarks,"oremark"=>$oremark);
       //  $name='Nitesh';
         //$date="sss"; 
        // var_dump($data);exit;
         if($status==2)
         {
            Mail::send('approveoutdoor', $data, function($message) use ($email, $name) {
               $emailcc=MailController::getcmyemail();
               $message->to($email, $name)->cc( $emailcc)->subject
                  ($name.' Outdoor request approved');
               $message->from( $emailcc,'Smart Vie');
            });
         }
         else {
            Mail::send('rejectedmail', $data, function($message) use ($email, $name) {
               $emailcc=MailController::getcmyemail();
               $message->to($email, $name)->cc( $emailcc)->subject
                  ($name.' Outdoor request reject');
               $message->from( $emailcc,'Smart Vie');
            });
         }
            return "1";
         }
               
         public function emailverify($name,$email,$code)
         {
          
         $data = array("name"=>$name,"code"=>$code);
          //  $name='Nitesh';
            //$date="sss";
             // var_dump($data);
               Mail::send('email_verify', $data, function($message) use ($email, $name) {
                  $message->to($email, $name)->subject
                     ('SmartVie email verification');
                  $message->from('smartvie@citilight.co','SmartVie');
               });
             
              
               return "1";
            }
      public function getcmyemail(){
         $allUsers = CompanyMaster::where('company_id',session('logged_session_data.company_id'))->orderBy('company_id', 'desc')->first();
    //     var_dump($allUsers->company_email);
         return $allUsers->company_email;
      }
}
