<?php

namespace App\Http\Controllers\Leave;

use App\Http\Requests\ApplyForLeaveRequest;
use App\Http\Requests\LeaveAdjsumentRequest;

use App\Repositories\CommonRepository;

use App\Repositories\LeaveRepository;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use App\Model\LeaveApplication;

use Illuminate\Http\Request;
use App\Http\Controllers\MailController;
use App\Model\LeaveType;
use App\Model\Employee;
use App\Lib\Enumerations\UserStatus;
use DateTime;
use Mail;




class ApplyForLeaveController extends Controller
{
	protected $MailController;
   
    protected $commonRepository;
    protected $leaveRepository;

    public function __construct(CommonRepository $commonRepository,LeaveRepository $leaveRepository,MailController $mailcontroller ){
        $this->commonRepository = $commonRepository;
        $this->leaveRepository  = $leaveRepository;
		 $this->MailController = $mailcontroller;
    }


    public function index(){
        $results = LeaveApplication::with(['employee','leaveType','approveBy','rejectBy'])
                    ->where('employee_id', session('logged_session_data.employee_id'))
                    ->orderBy('leave_application_id', 'desc')
                    ->paginate(10);
        return view('admin.leave.applyForLeave.index',['results'=>$results]);
    }


    public function create(){
        $leaveTypeList      = $this->commonRepository->leaveTypeList(session('logged_session_data.company_id'));
        $DayList      = $this->commonRepository->DayList();
        $getEmployeeInfo    = $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
        return view('admin.leave.applyForLeave.leave_application_form',['leaveTypeList' => $leaveTypeList,'getEmployeeInfo' => $getEmployeeInfo,'DayList' => $DayList]);
    }
	
	 public function create_adj(){
		 $employeeList = Employee::where('status',UserStatus::$ACTIVE)
         ->where('company_id', session('logged_session_data.company_id'))
         ->get();
        $leaveTypeList      = $this->commonRepository->leaveTypeList(session('logged_session_data.company_id'));
        $DayList      = $this->commonRepository->DayList();
        $getEmployeeInfo    = $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
        return view('admin.leave.applyForLeave.leave_adjustment',['leaveTypeList' => $leaveTypeList,'employeeList' => $employeeList,'DayList' => $DayList]);
    }
	
    public function compoff(){
         $employeeList = Employee::where('status',UserStatus::$ACTIVE)
         ->where('employee_id', session('logged_session_data.employee_id'))
         ->get();
        return view('admin.leave.setup.compoff_config',['employeeList' => $employeeList]);
    }


    public function getEmployeeLeaveBalance(Request $request){
         $leave_type_id = $request->leave_type_id;
         $employee_id   = $request->employee_id;
         if($leave_type_id != '' && $employee_id != ''){
             return $this->leaveRepository->calculateEmployeeLeaveBalance($leave_type_id,$employee_id,session('logged_session_data.company_id'));
         }
    }


    public function applyForTotalNumberOfDays(Request $request){
         $application_from_date =date("Y-m-d", strtotime($request->application_from_date));// dateConvertFormtoDB();
         $application_to_date   = date("Y-m-d", strtotime($request->application_to_date));
        // $select_day   = dateConvertFormtoDB($request->daytype);
         $leave_id   = $request->leave_id;
       
         return $this->leaveRepository->calculateTotalNumberOfLeaveDays($application_from_date,$application_to_date,$leave_id,session('logged_session_data.company_id'));
    }

 public function store(ApplyForLeaveRequest $request){
     $bug=0;
        $input = $request->all();
		 $getEmployeeInfo    = $this->commonRepository->getEmployeeDetails($input['supervisor']);
		 $selIinfo    = $this->commonRepository->getEmployeeDetails($input['employee_id']);
      //  $input['application_from_date'] = dateConvertFormtoDB($request->application_from_date);
      //  $input['application_to_date']   = dateConvertFormtoDB($request->application_to_date);
        $input['application_date']      =  date('Y-m-d');
       // echo $request->application_from_date;
        $fromtimestamp = strtotime($request->application_from_date);
        if ($fromtimestamp !== false) {
            $input['application_from_date']=date('Y-m-d', $fromtimestamp);
        } else {
            echo "Invalid date format";
        }
         $totimestamp = strtotime($request->application_to_date);
        if ($totimestamp !== false) {
            $input['application_to_date']=date('Y-m-d', $totimestamp);
        } else {
            echo "Invalid date format";
        }
     //   echo   $input['application_to_date']." ".$input['application_from_date'];
		 $results = LeaveType::OrderBy('leave_type_id','desc')->where('leave_type_id','=',$input['leave_type_id'])->get();
        try{
			  $leave_name;   
			//var_dump($selIinfo);
			//var_dump($input);
			foreach($results AS $value)
			{	 $leave_name=$value->leave_type_name;
				
			}
		
           // LeaveApplication::create($input);
			//$this->leaveRepository->send();
 		//  Mail::send();
        // \Mail::send(['emails.mailExample'], $data, function($message) {
         // $message->to('abc@gmail.com', 'Tutorials Point')->subject
            // ('Laravel Basic Testing Mail');
         // $message->from('xyz@gmail.com','Virat Gandhi');
      // });
	  $name=$selIinfo->first_name." ".$selIinfo->last_name;
	  $date=$input['application_date'];
	  $reqdate=date("d-m-Y",strtotime($input['application_from_date']))."-".date("d-m-Y",strtotime($input['application_to_date']));
	  $purpose=$input['purpose'];
	  $number_of_day=$input['number_of_day']." ".$leave_name;
	  $supervior=$getEmployeeInfo->first_name." ".$getEmployeeInfo->last_name;
	  $email=$getEmployeeInfo->email;
          
		    $leave= LeaveApplication::create($input);
   $mailsend=$this->MailController->sendMail($name,$date,$reqdate,$purpose,$number_of_day,$email,$supervior);
//var_dump($input);
      // Mail::send(['text'=>'mail'], $data, function($message) {
         // $message->to('nitesh.vyas@aatapaha.com', 'Tutorials Point')->subject
            // ('Laravel Basic Testing Mail');
         // $message->from('hrmaatapaha@gmail.com','HRM AATAPAHA');
      // });
     // echo "Basic Email Sent. Check your inbox.";
			 // var_dump($getEmployeeInfo->email);
				
               
//            echo $mailsend;
            if($mailsend==1)
			{
			$bug = 0;
			}
            else {
                $bug=0;
            }
        }
        catch(\Exception $e){
           // $bug = $e->errorInfo[1];
           // var_dump($e);exit;
			$bug=1;
        }

        if($bug==0){
           return redirect('applyForLeave')->with('success', 'Leave application successfully send.');
        } else {
          return redirect('applyForLeave')->with('success', 'Leave application successfully send.!, error to send email to reporting manager');
        }
    }
    public function store_adjust(LeaveAdjsumentRequest $request){
        $input = $request->all();
		// $getEmployeeInfo    = $this->commonRepository->getEmployeeDetails($input['supervisor']);
		 //$selIinfo    = $this->commonRepository->getEmployeeDetails($input['employee_id']);
        $input['application_from_date'] = date('Y-m-d');
        $input['application_to_date']   = date('Y-m-d');
        $input['application_date']      =  date('Y-m-d');
        $input['status']      =  2;
        $input['approve_by']      =  Auth::user()->user_id;
        $input['approve_date']      =  date('Y-m-d');
		// $results = LeaveType::OrderBy('leave_type_id','desc')->where('leave_type_id','=',$input['leave_type_id'])->get();
 				$bug=0;
		   LeaveApplication::create($input);

        if($bug==0){
            return redirect('applyForLeave/adjustment')->with('success', 'Leave adjustment updated successfully');
        } else {
            return redirect('applyForLeave/adjustment')->with('error', 'Something error found !, Please try again.');
        }
    }

public function send()
{
$mailid = "nitesh.vyas@citilight.co";
$subject = 'News Information.';
$data = array('email' => $mailid, 'subject' => $subject);
Mail::send('emails.newsinfo', $data, function ($message) use ($data) {
$message->from('niteshvyasbhl@gmail.com', 'News Information');
$message->to($data['email']);
$message->subject($data['subject']);
});
return redirect()->back()->with('message','Successfully Send Your Mail Id.');
}
}
