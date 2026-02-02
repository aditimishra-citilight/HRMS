<?php

namespace App\Http\Controllers\Leave;

use App\Repositories\LeaveRepository;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;

use App\Model\LeaveApplication;

use Illuminate\Http\Request;

use App\Model\Employee;
use App\Repositories\CommonRepository;
use App\Http\Controllers\MailController;
use App\Model\LeaveType;

class RequestedApplicationController extends Controller
{
	
    protected $leaveRepository;
 protected $commonRepository;
 protected $MailController;
    public function __construct(LeaveRepository $leaveRepository,CommonRepository $commonRepository,MailController $mailcontroller){
        $this->leaveRepository  = $leaveRepository;
		$this->commonRepository = $commonRepository;
		 $this->MailController = $mailcontroller;
    }


    public function index(){
        $hasSupervisorWiseEmployee = Employee::select('employee_id')->where('status','1')->where('supervisor_id',session('logged_session_data.employee_id'))
        ->where('company_id',session('logged_session_data.company_id'))
        ->get()->toArray();
        if(count($hasSupervisorWiseEmployee) == 0 ){
            $results = [];
        }else {
            $results  = LeaveApplication::with(['employee','leaveType'])
           // ->whereYear('application_date', date("Y"))
                        ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
                        ->orderBy('status','asc')
                        ->orderBy('leave_application_id','desc')
                        ->get();
        }
        return view('admin.leave.leaveApplication.leaveApplicationList',['results'=>$results]);
    }


    public function viewDetails($id){
        // Allow viewing by ID regardless of status (so link works even if already approved/rejected)
        $leaveApplicationData  = LeaveApplication::with(['employee'=>function($q){
            $q->with(['designation']);
        }])->with('leaveType')->where('leave_application_id',$id)->first();

        if(!$leaveApplicationData){
            return response()->view('errors.404', [], 404);
        }

        $currentBalance = 0;
        if ($leaveApplicationData->status == 1) {
            $currentBalance = $this->leaveRepository->calCulateEmployeeLeaveBalance($leaveApplicationData->leave_type_id,$leaveApplicationData->employee_id,session('logged_session_data.company_id'));
        }
        $canApprove = ($leaveApplicationData->status == 1); // 1 = pending, 2 = approved, 3 = rejected
        return view('admin.leave.leaveApplication.leaveDetails',['leaveApplicationData' => $leaveApplicationData,'currentBalance' => $currentBalance,'canApprove' => $canApprove]);
    }


    public function update(Request $request,$id){

        $data = LeaveApplication::findOrFail($id);
		$selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);
		$approval    = $this->commonRepository->getEmployeeDetails(session('logged_session_data.employee_id'));
			  $name=$selIinfo->first_name." ".$selIinfo->last_name;
			  		 $results = LeaveType::OrderBy('leave_type_id','desc')->where('leave_type_id','=',$data['leave_type_id'])->get();

		//var_dump($data);
		$frmdate=Date('l jS \of F Y',strtotime($data['application_from_date']));
		$todate=Date('l jS \of F Y',strtotime($data['application_to_date']));
		$duration=$data['number_of_day'];
		
		$purpose=$data['purpose'];
        $input = $request->all();

        if($request->status == 2) {

            $input['approve_date']     = date('Y-m-d');
            $input['approve_by']       = session('logged_session_data.employee_id');
			
        }else{
            $input['reject_date']      = date('Y-m-d');
            $input['reject_by']        = session('logged_session_data.employee_id');
        }

        try{
			 $leave_name;   
			//var_dump($selIinfo);
			//var_dump($input);
			foreach($results AS $value)
			{	 $leave_name=$value->leave_type_name;
				
			}
			$remark=$input['remarks'];
			$appdis=$approval->first_name." ".$approval->last_name;
			$email=$selIinfo->email;
            $data->update($input);
		    //  var_dump($selIinfo);exit;
		   	$mailsend=$this->MailController->approvereject($name,$request->status,$frmdate,$todate,$duration,$purpose,$leave_name,$remark,$appdis,$email);
            if($mailsend==1)
			{
			$bug = 0;
			}
           
        }
        catch(\Exception $e){
           // $bug = $e->errorInfo[1];
             $bug = 1;
        }
        if($bug==0){
            if($request->status == 2) {
               return redirect('requestedApplication')->with('success', 'Leave application approved successfully. ');
            }else{
                return redirect('requestedApplication')->with('success', 'Leave application reject successfully. ');
            }
        }else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }

    }

	
    public function approveOrRejectLeaveApplication(Request $request){

        $data = LeaveApplication::findOrFail($request->leave_application_id);
		var_dump($data);
		//$getEmployeeInfo    = $this->commonRepository->getEmployeeDetails($input['supervisor']);
$selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);
		$approval    = $this->commonRepository->getEmployeeDetails(session('logged_session_data.employee_id'));
			  $name=$selIinfo->first_name." ".$selIinfo->last_name;
			  		 $results = LeaveType::OrderBy('leave_type_id','desc')->where('leave_type_id','=',$data['leave_type_id'])->get();

		//var_dump($data);
		$frmdate=Date('l jS \of F Y',strtotime($data['application_from_date']));
		$todate=Date('l jS \of F Y',strtotime($data['application_to_date']));
		$duration=$data['number_of_day'];
		
		$purpose=$data['purpose'];
		$leave_name;  
		$remark=$input['remarks'];
			$appdis=$approval->first_name." ".$approval->last_name;
			$email=$approval->email;
			foreach($results AS $value)
			{	 $leave_name=$value->leave_type_name;
				
			}
        $input = $request->all();

        if($request->status == 2) {
            $input['approve_date']     = date('Y-m-d');
            $input['approve_by']       = session('logged_session_data.employee_id');
			$mailsend=$this->MailController->approvereject($name,$request->status,$frmdate,$todate,$duration,$purpose,$leave_name,$remark,$appdis,$email);
        }else{
            $input['reject_date']      = date('Y-m-d');
            $input['reject_by']        = session('logged_session_data.employee_id');
			$mailsend=$this->MailController->approvereject($name,$request->status,$frmdate,$todate,$duration,$purpose,$leave_name,$remark,$appdis,$email);
        }

        try{
			 
			//var_dump($selIinfo);
			//var_dump($input);
			
			
            //$data->update($input);
			
            $bug = 0;
           // $bug;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }
        if($bug==0){
            if($request->status == 2) {
				
               echo "approve";
            }else{
                echo "reject";
            }
        }else {
           echo "error";
        }
    }


}
