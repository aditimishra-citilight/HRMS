<?php

namespace App\Http\Controllers\Leave;

use App\Http\Requests\ApplyForLeaveRequest;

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
        $leaveTypeList      = $this->commonRepository->leaveTypeList();
        $DayList      = $this->commonRepository->DayList();
        $getEmployeeInfo    = $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
        return view('admin.leave.applyForLeave.leave_application_form',['leaveTypeList' => $leaveTypeList,'getEmployeeInfo' => $getEmployeeInfo,'DayList' => $DayList]);
    }
	
    public function compoff(){
         $employeeList = Employee::where('status',UserStatus::$ACTIVE)->get();
        return view('admin.leave.setup.compoff_config',['employeeList' => $employeeList]);
    }


    public function getEmployeeLeaveBalance(Request $request){
         $leave_type_id = $request->leave_type_id;
         $employee_id   = $request->employee_id;
         if($leave_type_id != '' && $employee_id != ''){
             return $this->leaveRepository->calculateEmployeeLeaveBalance($leave_type_id,$employee_id);
         }
    }


    public function applyForTotalNumberOfDays(Request $request){
         $application_from_date = dateConvertFormtoDB($request->application_from_date);
         $application_to_date   = dateConvertFormtoDB($request->application_to_date);
        // $select_day   = dateConvertFormtoDB($request->daytype);
         $leave_id   = dateConvertFormtoDB($request->leave_id);
       
         return $this->leaveRepository->calculateTotalNumberOfLeaveDays($application_from_date,$application_to_date,$leave_id);
    }


    public function store(ApplyForLeaveRequest $request){
        $input = $request->all();
		 $getEmployeeInfo    = $this->commonRepository->getEmployeeDetails($input['supervisor']);
		 $selIinfo    = $this->commonRepository->getEmployeeDetails($input['employee_id']);
        $input['application_from_date'] = dateConvertFormtoDB($request->application_from_date);
        $input['application_to_date']   = dateConvertFormtoDB($request->application_to_date);
        $input['application_date']      =  date('Y-m-d');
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
          
		    
   $mailsend=$this->MailController->sendMail($name,$date,$reqdate,$purpose,$number_of_day,$email,$supervior);
//var_dump($input);
      // Mail::send(['text'=>'mail'], $data, function($message) {
         // $message->to('nitesh.vyas@aatapaha.com', 'Tutorials Point')->subject
            // ('Laravel Basic Testing Mail');
         // $message->from('hrmaatapaha@gmail.com','HRM AATAPAHA');
      // });
     // echo "Basic Email Sent. Check your inbox.";
			 // var_dump($getEmployeeInfo->email);
				$bug=0;
		   LeaveApplication::create($input);
			if($mailsend==1)
			{
			$bug = 0;
			}
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
			var_dump($bug);
        }

        if($bug==0){
            return redirect('applyForLeave')->with('success', 'Leave application successfully send.');
        } else {
            return redirect('applyForLeave')->with('error', 'Something error found !, Please try again.');
        }
    }


}
