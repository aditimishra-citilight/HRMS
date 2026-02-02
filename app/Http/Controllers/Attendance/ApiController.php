<?php

namespace App\Http\Controllers\Attendance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\EmployeeAttendance;
use App\Model\LeaveType;
use App\Repositories\LeaveRepository;
use App\Model\LeaveApplication;
use App\Lib\Enumerations\LeaveStatus;
use Illuminate\Support\Facades\DB;
use App\Model\Employee;
use App\Lib\Enumerations\UserStatus;
use App\Model\EmployeeMissPunch;
use App\Model\EmployeeoutdoorPunch;
use App\Http\Requests\ApplyForLeaveRequest;
use App\Http\Controllers\MailController;
use App\Http\Controllers\AppMailController;
use App\Repositories\CommonRepository;
use App\Model\Policy;
use App\Repositories\EmployeeRepository;
use Mail;
use App\Repositories\AttendanceRepository;
use Carbon\Carbon;
use App\Model\CompanyMaster;

class ApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $commonRepository;
    protected $MailController;
	 protected $employee,$leaveRepository,$leaveApplication;
     protected $attendanceRepository;

    function __construct(
                       
                        LeaveApplication $leaveApplication,
                      Employee $employee,LeaveRepository $leaveRepository,CommonRepository $commonRepository,MailController $mailcontroller,AttendanceRepository $attendanceRepository,EmployeeRepository $employeeRepositories,AppMailController $appmailcontroller
                     )
    {
    
        $this->leaveApplication     = $leaveApplication;
     
        $this->employee             = $employee;
       
		$this->leaveRepository 		= $leaveRepository;
        $this->commonRepository = $commonRepository;
        $this->MailController = $mailcontroller;
        $this->AppMailController = $appmailcontroller;
        $this->AttendanceRepository = $attendanceRepository;
        $this->employeeRepositories = $employeeRepositories;
    }
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
     

       // try{

        // $this->validate($request,
         // [

          // 'finger_id' => 'required',
          
         // ]
        // );

        // $finger_id = $request->finger_id;
        // $in_out_time = $request->in_out_time ? $request->in_out_time : date("Y-m-d H:i:s");
        // $check = Employee::where('finger_id',$finger_id)->where('status','=',1)->count();

        // if($check <= 0){
         
            // return response()->json(['status' => 400,'message'=>'Employee Information not found or  employee not registered in payroll software']);

        // }
        // else{
            
            // $att = new EmployeeAttendance;

            // $att->finger_print_id = $finger_id;
            // $att->in_out_time = date("Y-m-d H:i:s", strtotime($in_out_time));

            // $att->save();

            // return response()->json(['status' => 202,'message'=>'Employee attendnance updated']);




        // }

       // }
       // catch(\Exception $e){
        
        // return $e;

       // }
    // }
public function summaryReportDataFormat(Request $request){
	  $employee_id = $request->employee_id;
      $company_id= $request->company_id;
      $leaveType      = $this->commonRepository->leaveTypeLists( $company_id);
        $employeeTotalLeaveDetails  = LeaveApplication::select('leave_application.*',DB::raw('SUM(leave_application.number_of_day) as leaveConsume'))
                                        ->where('employee_id',$employee_id)
										->whereBetween('approve_date',[date("Y-01-01"),date("Y-12-31")])
                                        ->groupBy('leave_application.leave_type_id')
                                        ->get()->toArray();
        $arrayFormat = [];
        foreach ($leaveType as $value){
			//if($value->leave_type_id ==1 || $value->leave_type_id ==2 || $value->leave_type_id ==3 || $value->leave_type_id ==4 || $value->leave_type_id ==6 )
				if($value->leave_type_id ==1 || $value->leave_type_id ==2 || $value->leave_type_id ==3  || $value->leave_type_id ==6 )
			{
            if($value->leave_type_id == 1){
                $action = "getEarnLeaveBalanceAndExpenseBalance";
                $getNumberOfEarnLeave       = $this->leaveRepository->calculateEmployeeEarnLeave($value->leave_type_id,$employee_id,$company_id,$action);
                $temp['num_of_day']         = $getNumberOfEarnLeave['totalEarnLeave'];
                $temp['leave_consume']      = $getNumberOfEarnLeave['leaveConsume'];
                $temp['current_balance']    = $getNumberOfEarnLeave['currentBalance'];

            }
			else if($value->leave_type_id == 2){
                $action = "getCausalLeaveBalanceAndExpenseBalance";
                $getNumberOfEarnLeave       = $this->leaveRepository->calculateEmployeeCausalLeave($value->leave_type_id,$employee_id,$company_id,$action);
                $temp['num_of_day']         = $getNumberOfEarnLeave['totalEarnLeave'];
                $temp['leave_consume']      = $getNumberOfEarnLeave['leaveConsume'];
                $temp['current_balance']    = $getNumberOfEarnLeave['currentBalance'];

            }
			else{
                $temp['num_of_day']     = $value->num_of_day;
                $a = array_search($value->leave_type_id, array_column($employeeTotalLeaveDetails, 'leave_type_id'));
                if(gettype($a) == 'integer'){
                    $temp['leave_consume']      = $employeeTotalLeaveDetails[$a]['leaveConsume'];
                    $temp['current_balance']    = $value->num_of_day - $employeeTotalLeaveDetails[$a]['leaveConsume'];
                }else{
                    $temp['leave_consume']       = 0;
                    $temp['current_balance']     =  $value->num_of_day;
                }
            }
            $temp['leave_type_id']      = $value->leave_type_id;
            $temp['leave_type_name']    = $value->leave_type_name;
            $arrayFormat[] = $temp;
			}
        }

        return $arrayFormat;
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
	 
	 
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function storemisspunch(Request $request)
    { if($request->employee_id==88)
        {
         echo "1";
        }
        else{
        if($request->miss_punch_type!="--Select Miss type--" && $request->miss_punch_time!="")
        {
       // echo $request->miss_punch_date;
        try{
            $selIinfo    = $this->commonRepository->getEmployeeDetails($request->employee_id);
            $supervisor   = $this->commonRepository->getEmployeeDetails($selIinfo->supervisor_id);
            // $input['miss_punch_time']=date("H:i:s", strtotime($request->miss_punch_time));
            $miss_punch_date=dateConvertFormtoDB($request->miss_punch_date);
            $miss_punch_time=date("H:i:s", strtotime($request->miss_punch_time));
            $request_date=dateConvertFormtoDB($request->request_date);
            // $input['miss_punch_date']=date("Y-m-D", strtotime($request->miss_punch_date));
            $data=array('status'=>1,'employee_id'=>$request->employee_id,"finger_id"=>$request->finger_id,"request_date"=>$request_date,"miss_punch_type"=>$request->miss_punch_type
            ,"miss_punch_date"=>$miss_punch_date,"miss_punch_time"=>$miss_punch_time,"remark"=>$request->remarks ?? 'none');
        
       //echo $selIinfo;exit;

       DB::table('employee_misspunch')->insert($data);
       //EmployeeMissPunch::insert($input);
        DB::commit();
            $email=$supervisor->email;
           $cmpid=$selIinfo->company_id;
            $allUsers = CompanyMaster::where('company_id',$cmpid)->orderBy('company_id', 'desc')->first();
           //    var_dump($allUsers->company_email);exit;
            $emailcc=$allUsers->company_email;
            $name=$selIinfo->first_name." ".$selIinfo->last_name."( ".$selIinfo->emp_code." )";
        $mailsend=$this->AppMailController->mail_attendance_update($name,$email,$request->request_date,$request->miss_punch_date,$miss_punch_time,$request->miss_punch_type,$request->remarks ?? 'none',$emailcc);
       // $mailsend=$this->MailController->mail_attendance_update($name,$email,$request->request_date,$request->miss_punch_date,$miss_punch_time,$request->miss_punch_type,$request->remarks);


          //  var_dump($selIinfo);exit;
            //var_dump($selIinfo);exit;
          //$mailsend=$this->MailController->approvereject($name,$request->status,$frmdate,$todate,$duration,$purpose,$leave_name,$remark,$appdis,$email);
          
         //var_dump($data)
        // echo $miss_punch_time;
        $bug = 0;
      
             
          }
          catch(\Exception $e){
            DB::rollback();
            echo $e;
          // var_dump($e);exit;
             // $bug = $e->errorInfo[1];
             // var_dump($e);exit;
           //  DB::rollback();
              $bug = 1;
          }
          if($bug==0){
             
                 echo "1";
             
          }else {
            echo "0";
          }
        }
        else {
            echo "0";
        }
    }
     }
     public function outdoorstore(Request $request){

        //   $data = EmployeeMissPunch::findOrFail($id);
          // $getdata = EmployeeMissPunch::findOrFail($id);
       //$selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);
       if($request->employee_id==88)
       {
        echo "1";
       }
       else{
       if($request->miss_punch_in_time!="" &&  $request->miss_punch_out_time!="")
       {
       
           try{
             $selIinfo    = $this->commonRepository->getEmployeeDetails($request->employee_id);
       
             $supervisor   = $this->commonRepository->getEmployeeDetails($request->supervisor_id);
              // var_dump($request->supervisor_id);exit;
             // $input['miss_punch_time']=date("H:i:s", strtotime($request->miss_punch_time));
             $miss_punch_date=dateConvertFormtoDB($request->miss_punch_date);
             $miss_punch_dates=date('d/m/Y',strtotime($request->miss_punch_date));
             //$miss_punch_time=date("H:i:s", strtotime($request->miss_punch_time));
             $miss_punch_in_time=date("H:i:s", strtotime($request->miss_punch_in_time));
             $miss_punch_out_time=date("H:i:s", strtotime($request->miss_punch_out_time));
             // $input['miss_punch_date']=date("Y-m-D", strtotime($request->miss_punch_date));
             $data=array('status'=>1,'employee_id'=>$request->employee_id,"finger_id"=>$request->finger_id,"request_date"=>$request->request_date,"Location"=>$request->Location
             ,"miss_punch_date"=>$miss_punch_date,"miss_punch_in_time"=>$miss_punch_in_time,"miss_punch_out_time"=>$miss_punch_out_time,"remark"=>$request->remarks);
        // $email=$selIinfo->email;
                 $semail=$supervisor->email;
                // $name=$selIinfo->first_name." ".$selIinfo->last_name."( ".$selIinfo->emp_code." )";
                 $sname=$selIinfo->first_name." ".$selIinfo->last_name;
                 $email=$selIinfo->email;
                 $cmpid=$selIinfo->company_id;
                  $allUsers = CompanyMaster::where('company_id',$cmpid)->orderBy('company_id', 'desc')->first();
                 //    var_dump($allUsers->company_email);exit;
                  $emailcc=$allUsers->company_email;
        //     // $outdoor_time=$miss_punch_in_time+" to "+$miss_punch_out_time;
 $mailsend=$this->AppMailController->send_outdoor($sname,$semail,$request->request_date,$miss_punch_dates,$miss_punch_in_time,$miss_punch_out_time,$request->Location,$request->remarks,$emailcc);
        //     // var_dump($data);exit;
        DB::table('employee_outdoor')->insert($data);
        //     // EmployeeMissPunch::insert($input);
        DB::commit();
        
         $bug = 0;
       
              
           }
           catch(\Exception $e){
             DB::rollback();
             print($e);exit;
       
                $bug = 1;
           }
           if($bug==0){
             
            echo "1";
        
     }else {
       echo "0";
     }
    }
    else {
        echo "0";
    }
}
       }
    //    public function attendancereport(Request $request){
    //     $employeeget = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',$request->employee_id)->get();
	// 	$shift_id=0;
	// 	foreach($employeeget as $empinfo)
	// 	{
	// 		$shift_id=$empinfo->work_shift_id;
	// 	}
    //     // $results=[];
  
    //          $results = $this->AttendanceRepository->getEmployeeMonthlyAttendance(dateConvertFormtoDB($request->startdate), dateConvertFormtoDB($request->endate),$request->employee_id,$shift_id);
    //    //var_dump($results);
    //   echo json_encode($request);
    // }
       public function attendancereport(Request $request){
        $employeeget = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',$request->employee_id)->get();
		$shift_id=0;
		foreach($employeeget as $empinfo)
		{
			$shift_id=$empinfo->work_shift_id;
		}
        $results=[];
  
            $results = $this->AttendanceRepository->getEmployeeMonthlyAttendance(dateConvertFormtoDB($request->startdate), dateConvertFormtoDB($request->endate),$request->employee_id,$shift_id,'1');
       
      echo json_encode($results);
    }

//Employee Leave Data  
    public function getEmployeeLeaveBalance(Request $request){
        $leave_type_id = $request->leave_type_id;
        $employee_id   = $request->employee_id;
        $company_id     =$request->company_id;
        if($leave_type_id != '' && $employee_id != ''){
            echo $this->leaveRepository->calculateEmployeeLeaveBalance($leave_type_id,$employee_id,$company_id);
        }
    }

    public function applyForTotalNumberOfDays(Request $request){
        $application_from_date = dateConvertFormtoDB($request->application_from_date);
        $application_to_date   = dateConvertFormtoDB($request->application_to_date);
       // $select_day   = dateConvertFormtoDB($request->daytype);
        $leave_id   = dateConvertFormtoDB($request->leave_id);
      
        echo $this->leaveRepository->calculateTotalNumberOfLeaveDays($application_from_date,$application_to_date,$leave_id,1);
   }

        public function leavetype()
        {
            $leaveTypeList      = $this->commonRepository->leaveTypeList();

           echo  json_encode($leaveTypeList);
        }

        public function applyleavestore(ApplyForLeaveRequest $request){
           // var_dump($request->number_of_day);
            $bug=0;
            if($request->employee_id==88)
            {   
             echo "1";
            }
            else{
               $input = $request->all();
                $selIinfo    = $this->commonRepository->getEmployeeDetails($input['employee_id']);
                $getEmployeeInfo    = $this->commonRepository->getEmployeeDetails($selIinfo->supervisor_id);//$input['supervisor_id']);
              //  $selIinfo    = $this->commonRepository->getEmployeeDetails($input['employee_id']);
              //  var_dump($selIinfo);exit;   
               $input['application_from_date'] = dateConvertFormtoDB($request->application_from_date);
               $input['application_to_date']   = dateConvertFormtoDB($request->application_to_date);
               $input['application_date']      =  date('Y-m-d');
                $results = LeaveType::OrderBy('leave_type_id','desc')->where('leave_type_id','=',$input['leave_type_id'])->get();
                $balance= $this->leaveRepository->calculateEmployeeLeaveBalance($input['leave_type_id'],$request->employee_id,$selIinfo->company_id);
               // var_dump($balance);
                if($balance>=$input['number_of_day'])
                {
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
                $cmpid=$selIinfo->company_id;
                $allUsers = CompanyMaster::where('company_id',$cmpid)->orderBy('company_id', 'desc')->first();
                //    var_dump($allUsers->company_email);exit;
                $emailcc=$allUsers->company_email;
                    $leave= LeaveApplication::create($input);
                $mailsend=$this->AppMailController->sendMail($name,$date,$reqdate,$purpose,$number_of_day,$email,$supervior,$emailcc);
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
                 var_dump($e);exit;
                   $bug=0;
               }
       
               if($bug==0){
                  echo "1";
               } else {
                echo "0";
               }
            }
            else {
                echo "0";
            }
        }
           }
           
    public function employeeLeaveReport(Request $request){
        $employeeList = Employee::where('status',1)->get();
        $results = [];
       // var_dump($request->employee_id);exit;
        
      
            $results = LeaveApplication::with(['employee','leaveType','approveBy'])
                       // ->where('status',LeaveStatus::$APPROVE)
                        ->where('employee_id',$request->employee_id)
                        ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
                        ->orderBy('leave_application_id','DESC')
                        ->get();
                        $response=array();
                        foreach( $results as $result)
                        {
                            $approve;
                            if($result->approveBy==null)
                            {
                                $approve="";    
                            }
                            else {
                                $approve=$result->approveBy->first_name." ".$result->approveBy->last_name;
                            }
                      //   echo ($result->leave_application_id);
                        // $oldvm = $precentmeter;
                         $response[]=array(
                        'leave_type_id'=>$result->leave_type_id,
                        'application_date'=>$result->application_date,
                        'application_from_date'=>$result->application_from_date,
                        'application_to_date'=>$result->application_to_date,
                        'number_of_day'=>$result->number_of_day,
                        'status'=>$result->status,
                        'approve_by'=>$approve,
                       
                        );
                       
                        }
                        echo json_encode($response);

    }
    public function updateemp(Request $request){
        if($request->id==88)
        {
         echo "1";
        }
        else{
        $response=[];
        $employee = Employee::findOrFail($request->id);
        $id= $request->id;
        $photo = $request->image;
        if($photo){
            $imgName = md5(str_random(30).time());
            // $request->file('photo')->move('uploads/employeePhoto/',$imgName);
            $output_file=base64_decode($photo);

            $myfile = fopen("uploads/employeePhoto/".$imgName.".jpg", "w") or die("Unable to open file!");
            fwrite($myfile, $output_file);
            fclose($myfile);
            // if(file_exists('uploads/employeePhoto/'.$employee->photo) AND !empty($employee->photo)){
            //     unlink('uploads/employeePhoto/'.$employee->photo);
            // }
           // $employeePhoto['photo'] = $imgName;
        }
        // $employeeDataFormat  = $this->employeeRepositories->makeEmployeePersonalInformationDataFormat($request->all());
        // if(isset($employeePhoto)){
        //     $employeeData = $employeeDataFormat + $employeePhoto;
        // }else{
        //     $employeeData = $employeeDataFormat;
        // }

        try{

            Employee::where('employee_id', $id)->update(array('photo' => $imgName.".jpg"));

            // DB::beginTransaction();

            // $employeeAccountDataFormat  = $this->employeeRepositories->makeEmployeeAccountDataFormat($request->all(),'update');
            // User::where('user_id',$employee->user_id)->update($employeeAccountDataFormat);

            // // Update Personal Information
            // $employee->update($employeeData);

            // // Delete education qualification
        
            // DB::commit();
            $bug = 0;
        }
        catch(\Exception $e){
            DB::rollback();
           print($e);
        }
        
        if($bug == 0){
            $response[]=array(
		
				'image'=>$imgName.".jpg",
				);

          echo $imgName.".jpg";
        }else {
            echo "0";
        }
    }
}
		
public function approval_supervior(Request $request){
    $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('status','1')->where('supervisor_id',$request->supervisor )->get()->toArray();
    if(count($hasSupervisorWiseEmployee) == 0 ){
        $results = [];
    }else {
        $results = LeaveApplication::with(['employee','leaveType'])
        ->whereYear('application_date', date("Y"))
                    ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
                    ->where('status',1)
                    ->orderBy('status','asc')
                    ->orderBy('leave_application_id','desc')
                    ->get();
    }
    $response=array();
    foreach( $results as $result)
    {
    $response[]=array(
        'FirstName'=>$result->employee->first_name,
         'LastName'=>$result->employee->last_name,
        'type'=>$result->leaveType->leave_type_name,
     //   'date'=>$result->application_date,
        'date'=>date('d-M',strtotime($result->application_from_date))." to ".date('d-M',strtotime($result->application_to_date)),
        'number_of_day'=>$result->number_of_day,
        'status'=>'Action',
        'apptype'=>'leave',
        'id'=>"$result->leave_application_id",
      
       
        );
    }
    $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('supervisor_id',$request->supervisor)->get()->toArray();

    //  $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('department_id','12')
    //  ->where('status',UserStatus::$ACTIVE)
     // ->get()->toArray();
     // var_dump($hasSupervisorWiseEmployee);exit;
      if(count($hasSupervisorWiseEmployee) == 0 ){
          $resultso = [];
        }else {
      $resultso = EmployeeoutdoorPunch::with(['employee'])
      ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
      ->whereYear('miss_punch_date', date("Y"))
      ->where('status',1)
      ->orderBy('id', 'desc')

     ->get();
        }

      //  var_dump($resultso);exit;
      //  $results = WorkShift::orderBy('work_shift_id','desc')->get();
     // $employeeList =  $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
     foreach( $resultso as $resulto)
     {
     $response[]=array(
        'FirstName'=>$resulto->employee->first_name,
        'LastName'=>$resulto->employee->last_name,
         'type'=>"Outdoor",
      //   'date'=>$result->application_date,
      
         'date'=>date('d-M',strtotime($resulto->miss_punch_date)),
         'status'=>'Action',
         'apptype'=>'Outdoor',
         'id'=>"$resulto->id",
       
        
         );
     }
    // if($request->department_id==12)
     //{
        $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('supervisor_id',$request->supervisor)->get()->toArray();

   //  $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('department_id','12')
   //   ->where('status',UserStatus::$ACTIVE)
     // ->get()->toArray();
    //  var_dump(count($hasSupervisorWiseEmployee));exit;
      if(count($hasSupervisorWiseEmployee) == 0 ){
          $resultsm = [];
        }else {
    //   $resultsm = EmployeeMissPunch::with(['employee'])
    //   ->where('status',1)
    //   ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
    //   ->whereYear('miss_punch_date', date("Y"))
    //   ->whereMonth('miss_punch_date', Carbon::now()->month)
    //   ->orderBy('id', 'desc')
    //   ->get();
    $resultsm=EmployeeMissPunch::select(DB::raw('employee.first_name,employee.last_name,employee.supervisor_id,employee_misspunch.*'))->with(['employee'])
    ->Join('employee', 'employee.employee_id', '=','employee_misspunch.employee_id')
    ->whereYear('request_date', date("Y"))
  ->whereMonth('request_date', date("m"))
    ->whereIn('employee.employee_id',array_values($hasSupervisorWiseEmployee))
    ->where('employee_misspunch.status','1') 
    ->groupBy('request_date','employee.employee_id', 'employee_misspunch.id') 
    ->orderBy('id', 'desc')
    ->get();
        }
     // var_dump($resultsm);
        foreach( $resultsm as $result)
     {
     $response[]=array(
        'FirstName'=>$result->employee->first_name,
        'LastName'=>$result->employee->last_name,
         'type'=>"Miss Punch",
      //   'date'=>$result->application_date,
         'date'=>date('d-M',strtotime($result->miss_punch_date)),
         'status'=>'Action',
         'apptype'=>'misspunch',
         'id'=>"$result->id",
       
        
         );
     //}
    }
    echo json_encode($response);
    //ApiAttendanceController::outdoorapplication($request->supervisor);
    //return view('admin.leave.leaveApplication.leaveApplicationList',['results'=>$results]);
}
public function outdoorapplication($supervisor){
    $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('supervisor_id',$supervisor)->get()->toArray();

  //  $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('department_id','12')
  //  ->where('status',UserStatus::$ACTIVE)
   // ->get()->toArray();
   // var_dump($hasSupervisorWiseEmployee);exit;
    if(count($hasSupervisorWiseEmployee) == 0 ){
        $results = [];
      }else {
    $results = EmployeeoutdoorPunch::with(['employee'])
    ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
    ->orderBy('id', 'desc')
   // ->paginate(10);'
   ->orderBy('id', 'desc')
   ->get();
      }
     // var_dump($results);exit;
    //  $results = WorkShift::orderBy('work_shift_id','desc')->get();
   // $employeeList =  $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
   foreach( $results as $result)
   {
   $response[]=array(
       'Name'=>$result->employee->first_name." ".$result->employee->last_name,
       'type'=>"Outdoor",
    //   'date'=>$result->application_date,
       'date'=>date('d-M',strtotime($result->miss_punch_in_time))." to ".date('d-M',strtotime($result->miss_punch_out_time)),
       'status'=>'Action',
       'apptype'=>'Outdoor',
       'id'=>"$result->id",
     
      
       );
   }
   echo json_encode($response);
      //return view('admin.attendance.outdoorduty.ODApplicationList',['results' => $results]);
  }
  public function viewLDetails(Request $request){
    $result  = LeaveApplication::with(['employee'=>function($q){
        $q->with(['designation']);
    }])->with('leaveType')->where('leave_application_id', $request->id)->where('status',1)->first();

    // if(!$leaveApplicationData){
    //     return response()->view('errors.404', [], 404);
    // }

    //$currentBalance        = $this->leaveRepository->calCulateEmployeeLeaveBalance($result->leave_type_id,$result->employee_id);
   // return view('admin.leave.leaveApplication.leaveDetails',['leaveApplicationData' => $leaveApplicationData,'currentBalance' => $currentBalance]);
  
    $response['Name']=$result->employee->first_name." ".$result->employee->last_name;
    $response[ 'from_date']=date('d-m-Y',strtotime($result->application_from_date));
    $response['to_date']=date('d-m-Y',strtotime($result->application_to_date));
    $response['number_of_day']=$result->number_of_day;
    $response['purpose']=$result->purpose;
    //   'date'=>$result->application_date
     
      
       
   
   echo json_encode($response);
}
public function miss_viewDetails(Request $request){
    DB::beginTransaction();
    $result  = EmployeeMissPunch::with(['employee'=>function($q){
        $q->with(['designation']);
    }])->where('id', $request->id)->where('status',1)->first();

    // if(!$results){
    //     return response()->view('errors.404', [], 404);
    // }
    $response['Name']=$result->employee->first_name." ".$result->employee->last_name;
    $response['miss_punch_type']=$result->miss_punch_type;
    $response['miss_punch_date']=date('d-m-Y',strtotime($result->miss_punch_date));
    $response['miss_punch_time']=$result->miss_punch_time;
    $response['remark']=$result->remark;
    $response['request_date']=date('d-m-Y',strtotime($result->request_date));
    
echo json_encode($response);
    //$currentBalance        = $this->leaveRepository->calCulateEmployeeLeaveBalance($leaveApplicationData->leave_type_id,$leaveApplicationData->employee_id);
    //return view('admin.attendance.misspunch.viewDetails',['results' => $results]);
}
public function outdoor_viewDetails(Request $request){
    DB::beginTransaction();
    $result  = EmployeeoutdoorPunch::with(['employee'=>function($q){
        $q->with(['designation']);
    }])->where('id', $request->id)->where('status',1)->first();

    // if(!$results){
    //     return response()->view('errors.404', [], 404);
    // }    
    $response['Name']=$result->employee->first_name." ".$result->employee->last_name;
    $response['miss_punch_in_time']=$result->miss_punch_in_time;
    $response['miss_punch_date']=date('d-m-Y',strtotime($result->miss_punch_date));
    $response['miss_punch_out_time']=$result->miss_punch_out_time;
    $response['remark']=$result->remark;
    $response['request_date']=date('d-m-Y',strtotime($result->request_date));
    
echo json_encode($response);
    //$currentBalance        = $this->leaveRepository->calCulateEmployeeLeaveBalance($leaveApplicationData->leave_type_id,$leaveApplicationData->employee_id);
    //return view('admin.attendance.misspunch.viewDetails',['results' => $results]);
}
public function leaveupdate(Request $request){

    $data = LeaveApplication::findOrFail($request->id);
    $selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);
    $approval    = $this->commonRepository->getEmployeeDetails( $request->employeeid);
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
        $input['approve_by']       = $request->employeeid;
        
    }else{
        $input['reject_date']      = date('Y-m-d');
        $input['reject_by']        = $request->employeeid;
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
        $bug=0;
        $cmpid=$selIinfo->company_id;
        $allUsers = CompanyMaster::where('company_id',$cmpid)->orderBy('company_id', 'desc')->first();
       //    var_dump($allUsers->company_email);exit;
        $emailcc=$allUsers->company_email;
        //  var_dump($selIinfo);exit;
           $mailsend=$this->AppMailController->approvereject($name,$request->status,$frmdate,$todate,$duration,$purpose,$leave_name,$remark,$appdis,$email,$emailcc);
        // if($mailsend==1)
        // {
        // $bug = 0;
        // }
       
    }
    catch(\Exception $e){
        
       // $bug = $e->errorInfo[1];
         $bug = 1;
    }
    if($bug==0){
        if($request->status == 2) {
            $response["status"]="1";
          // return redirect('requestedApplication')->with('success', 'Leave application approved successfully. ');
        }else{
           // return redirect('requestedApplication')->with('success', 'Leave application reject successfully. ');
           $response["status"]="2";
        }
    }else {
       // return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        $response["status"]="3";
    }   
echo json_encode( $response);
}
public function misspunch_update(Request $request){

    $data = EmployeeMissPunch::findOrFail($request->id);
    $getdata = EmployeeMissPunch::findOrFail($request->id);
$selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);
$approval    = $this->commonRepository->getEmployeeDetails($request->employeeid);
    $name=$selIinfo->first_name." ".$selIinfo->last_name;
       //  $results = LeaveType::OrderBy('leave_type_id','desc')->where('leave_type_id','=',$data['leave_type_id'])->get();

//var_dump($data);
$punchdate=$getdata['miss_punch_date'];
$miss_punch_time=$getdata['miss_punch_time'];
$requestdate=$getdata['request_date'];
$punch_type=$getdata['miss_punch_type'];
//$todate=Date('l jS \of F Y',strtotime($data['application_to_date']));
//$duration=$data['number_of_day'];
      $aprej=0;
$purpose=$data['purpose'];
    $input = $request->all();
    $remark=$request->remarks;
   //var_dump($request->status );exit;
    if($request->status == 2) {

       $approve_date     = date('Y-m-d');
        $approve_by      = $request->employeeid;
        $punchdata['finger_print_id']=$getdata['finger_id'];
        $punchdata['in_out_time']= dateConvertFormtoDB($punchdate). ' ' .date("H:i:s", strtotime($miss_punch_time));
        $aprej=1;
        $id=$request->id;
       
      
  
    }else{
        $reject_date      = date('Y-m-d');
        $reject_by        = $request->employeeid;
        $aprej=0;
        $id=$request->id;
    }
    try{
      $email=$selIinfo->email;
      $name=$selIinfo->first_name." ".$selIinfo->last_name."( ".$selIinfo->emp_code." )";
      if( $aprej==1)
      {
        $cmpid=$selIinfo->company_id;
        $allUsers = CompanyMaster::where('company_id',$cmpid)->orderBy('company_id', 'desc')->first();
       //    var_dump($allUsers->company_email);exit;
        $emailcc=$allUsers->company_email;
        //  var_dump($selIinfo);exit;
           $mailsend=$this->AppMailController->mail_attendance_approved($name,$email,$requestdate,$punchdate,$miss_punch_time,$punch_type,$remark,$emailcc);
    DB::update('update employee_misspunch set approve_date = ?,approve_by=?, status=?,ownerremark=? where id = ?',[$approve_date,$approve_by,$request->status,$remark,$id]);
      }
      else {
        $cmpid=$selIinfo->company_id;
        $allUsers = CompanyMaster::where('company_id',$cmpid)->orderBy('company_id', 'desc')->first();
       //    var_dump($allUsers->company_email);exit;
        $emailcc=$allUsers->company_email;
        //  var_dump($selIinfo);exit;
           $mailsend=$this->AppMailController->mail_attendance_reject($name,$email,$requestdate,$punchdate,$miss_punch_time,$punch_type,$remark,$emailcc);
        DB::update('update employee_misspunch set reject_date = ?,reject_by=?, status=?,ownerremark=? where id = ?',[$reject_date,$reject_by,$request->status,$remark,$id]);
      }
      //$remark=$input['remarks'];
  $appdis=$approval->first_name." ".$approval->last_name;

  $email=$approval ->email;
 // DB::update('update employee_misspunch set approve_date = ?,approve_by=?, status=? where id = ?',[$approve_date,$approve_by,$request->status,$id]);
      //  $data->update($input);
      if($request->status == 2) {
      EmployeeAttendance::insert($punchdata);
      }
       DB::commit();
    //  var_dump($selIinfo);exit;
 //    $mailsend=$this->MailController->approvereject($name,$request->status,$frmdate,$todate,$duration,$purpose,$leave_name,$remark,$appdis,$email);
    //
  $bug = 0;

       
    }
    catch(\Exception $e){
      var_dump($e);
       // $bug = $e->errorInfo[1];
     //  DB::rollback();
         $bug = 1;
    }
    if($bug==0){
        if($request->status == 2) {
            $response["status"]="1";
          // return redirect('requestedApplication')->with('success', 'Leave application approved successfully. ');
        }else{
           // return redirect('requestedApplication')->with('success', 'Leave application reject successfully. ');
           $response["status"]="2";
        }
    }else {
       // return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        $response["status"]="3";
    }   
echo json_encode( $response);

}

public function outdoor_update(Request $request){

    $data = EmployeeoutdoorPunch::findOrFail($request->id);
    $getdata = EmployeeoutdoorPunch::findOrFail($request->id);
    $selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);

    $supervisor   = $this->commonRepository->getEmployeeDetails($request->employeeid);
$approval    = $this->commonRepository->getEmployeeDetails($request->employeeid);
    $name=$selIinfo->first_name." ".$selIinfo->last_name;
       //  $results = LeaveType::OrderBy('leave_type_id','desc')->where('leave_type_id','=',$data['leave_type_id'])->get();

//var_dump($data);
$miss_punch_date=date('d/m/Y',strtotime($data['miss_punch_date']));
//$miss_punch_time=date("H:i:s", strtotime($request->miss_punch_time));
$miss_punch_in_time=date("H:i:s", strtotime($data['miss_punch_in_time']));
$miss_punch_out_time=date("H:i:s", strtotime($data['miss_punch_out_time']));
//$todate=Date('l jS \of F Y',strtotime($data['application_to_date']));
//$duration=$data['number_of_day'];
      $aprej=0;
$purpose=$data['purpose'];
    $input = $request->all();
    $remark=$request->remarks;
    $oremark=$request->oremarks;
    $email=$selIinfo->email;
    //$semail=$supervisor->email;
    $name=$selIinfo->first_name." ".$selIinfo->last_name."( ".$selIinfo->emp_code." )";
   // $sname=$supervisor->first_name." ".$selIinfo->last_name;
  // var_dump($request->status );exit;
  $punchdate = $miss_punch_date; // in 'd/m/Y' format
  $punch_in_time = $miss_punch_in_time; // in 'H:i' or 'H:i:s' format
  $punch_out_time = $miss_punch_out_time; // in 'H:i' or 'H:i:s' format

    if($request->status == 2) {

       $approve_date     = date('Y-m-d');
        $approve_by      = $request->employeeid;
       
        $aprej=1;
        $id=$request->id;
       
      
  
    }else{
        $reject_date      = date('Y-m-d');
        $reject_by        = $request->employeeid;
        $aprej=0;
        $id=$request->id;
    }
    try{
      $email=$selIinfo->email;
      $name=$selIinfo->first_name." ".$selIinfo->last_name."( ".$selIinfo->emp_code." )";
      if( $aprej==1)
      {
       
     // $outdoor_time=$miss_punch_in_time+" to "+$miss_punch_out_time;
     $cmpid=$selIinfo->company_id;
     $allUsers = CompanyMaster::where('company_id',$cmpid)->orderBy('company_id', 'desc')->first();
    //    var_dump($allUsers->company_email);exit;
     $emailcc=$allUsers->company_email;
     //  var_dump($selIinfo);exit;
      //  $mailsend=$this->AppMailController->approve_out_reject($name,$email,"2",$request->request_date,$miss_punch_date,$miss_punch_in_time,$miss_punch_out_time,$request->Location,$request->remarks,$oremark);
     DB::update('update employee_outdoor set approve_date = ?,approve_by=?, status=?,ownerremark=? where id = ?',[$approve_date,$approve_by,$request->status,$oremark,$id]);
      }
      else {
        $cmpid=$selIinfo->company_id;
        $allUsers = CompanyMaster::where('company_id',$cmpid)->orderBy('company_id', 'desc')->first();
       //    var_dump($allUsers->company_email);exit;
        $emailcc=$allUsers->company_email;
        //  var_dump($selIinfo);exit;
         //  $mailsend=$this->AppMailController->approve_out_reject($name,$email,"2",$request->request_date,$miss_punch_date,$miss_punch_in_time,$miss_punch_out_time,$request->Location,$request->remarks,$oremark);
       DB::update('update employee_outdoor set reject_date = ?,reject_by=?, status=?,ownerremark=? where id = ?',[$reject_date,$reject_by,$request->status,$oremark,$id]);
      }
      //$remark=$input['remarks'];
  $appdis=$approval->first_name." ".$approval->last_name;

  $email=$selIinfo->email;
 // DB::update('update employee_misspunch set approve_date = ?,approve_by=?, status=? where id = ?',[$approve_date,$approve_by,$request->status,$id]);
      //  $data->update($input);
    
       DB::commit();
    //  var_dump($selIinfo);exit;
 //    $mailsend=$this->MailController->approvereject($name,$request->status,$frmdate,$todate,$duration,$purpose,$leave_name,$remark,$appdis,$email);
    //
  $bug = 0;

       
    }
    catch(\Exception $e){
      var_dump($e);
       // $bug = $e->errorInfo[1];
     //  DB::rollback();
         $bug = 1;
    }
    if($bug==0){
        if($request->status == 2) {
            $fingerprint_id=$selIinfo->finger_id;

            $in_datetime = dateConvertFormtoDB($punchdate) . ' ' . date("H:i:s", strtotime($punch_in_time));
            $out_datetime = dateConvertFormtoDB($punchdate) . ' ' . date("H:i:s", strtotime($punch_out_time));
            
            EmployeeAttendance::insert([
              'finger_print_id' => $fingerprint_id,
              'in_out_time' => $in_datetime,
          ]);
          
          // Insert OUT record
          EmployeeAttendance::insert([
              'finger_print_id' => $fingerprint_id,
              'in_out_time' => $out_datetime,       
             ]);
            $response["status"]="1";
          // return redirect('requestedApplication')->with('success', 'Leave application approved successfully. ');
        }else{
           // return redirect('requestedApplication')->with('success', 'Leave application reject successfully. ');
           $response["status"]="2";
        }
    }else {
       // return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        $response["status"]="3";
    }   
echo json_encode( $response);
}
public function expense(Request $request){
    $response=[];
    $image=$request->image;
    $image_name="";
    $employee_id=$request->employee_id;
    $company_id=$request->company_id;
    if(isset( $image))
    {
   // var_dump($image);
$folderPath = "uploads/selife/";
$code=rand(10000,100000);
$image_name=$code.".jpg";
$output_file=base64_decode($image);
$myfile = fopen($folderPath.$code.".jpg", "w") or die("Unable to open file!");
fwrite($myfile, $output_file);
fclose($myfile);
    }
    try{
        $expense_type=$request->expense_type;
if($expense_type=="Hotel")
{
$Billamout=$request->Billamout;
$checkindate=dateConvertFormtoDB($request->checkindate);
$checkoudate=dateConvertFormtoDB($request->checkoutdate);
$hotelpaid=$request->hotelpaid;

$name=$request->name;
    DB::insert("insert into expense(name,expense_type,checkindate,checoutdate,totalbillamount,amountpaid,fileupload,company_id)values(?,?,?,?,?,?,?,?)",
    [$name,$expense_type,$checkindate,$checkoudate,$Billamout,$hotelpaid,$image_name,$company_id]);

        $bug = 0;
}
else  if($expense_type=="Travel")
{
$Billamout=$request->Billamout;
$checkindate=dateConvertFormtoDB($request->checkindate);
$startcity=$request->startcity;
$endcity=$request->endcity;
$travel_by=$request->travel_by;
$expense_type=$request->expense_type;
$name=$request->name;
    DB::insert("insert into expense(name,expense_type,checkindate,travel_by,totalbillamount,startcity,endcity,company_id)values(?,?,?,?,?,?,?,?)",
    [$name,$expense_type,$checkindate,$travel_by,$Billamout,$startcity,$endcity,$company_id]);

        $bug = 0;
}
else  if($expense_type=="Food")
{
$Billamout=$request->Billamout;
$checkindate=dateConvertFormtoDB($request->checkindate);
$typefood=$request->typefood;
$expense_type=$request->expense_type;
$name=$request->name;
    DB::insert("insert into expense(name,expense_type,checkindate,food_type,totalbillamount,company_id)values(?,?,?,?,?,?)",
    [$name,$expense_type,$checkindate,$typefood,$Billamout,$company_id]);

        $bug = 0;
}
}
    catch(\Exception $e){
        DB::rollback();
       print($e);
    }
    
    if($bug == 0){
      
      echo "1";
    }else {
        echo "0";
    }
}
public function dailyvisit(Request $request){
    $response=[];
    try{
        $visit_type= $request->visit_type;
        $visit_with=$request->visit_with;
        $visit_meeting= $request->visit_meeting;
        $customer_name=$request->customer_name;
        $mobile_customer= $request->mobile_customer;
        $order_received= $request->order_received;
        $clinic_shopname= $request->clinic_shopname;
        $degree=$request->degree;
        $email_customer=$request->email_customer;
        $area=$request->area;
        $dealer=$request->dealer;
        $city=$request->city;
        $recep=$request->recep;
        $comments=$request->comments;
        $lat=$request->lat;
        $lng=$request->lng;
        $address=$request->address;
        $employee_id=$request->employee_id;
        $image=$request->image;
        $image_name="";
        $company_id=$request->company_id;
        if(isset( $image))
        {
       // var_dump($image);
$folderPath = "uploads/selife/";
$code=rand(10000,100000);
$image_name=$code.".jpg";
$output_file=base64_decode($image);
$myfile = fopen($folderPath.$code.".jpg", "w") or die("Unable to open file!");
fwrite($myfile, $output_file);
fclose($myfile);
        }
$name=$request->name;
        
    DB::insert("INSERT INTO `daily_visit`(`visit_type`, `visit_with`, `visit_meeting`, `customer_name`, `mobile_customer`, `order_received`, `clinic_shopname`, `degree`, `email_customer`, `area`, `dealer`, `city`, `recep`, `comments`,`lat`,`lng`,`address`,`employee_id`,`business_card`,`company_id`)values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
    [$visit_type,$visit_with,$visit_meeting,$customer_name, $mobile_customer, $order_received, $clinic_shopname, $degree, $email_customer,$area, $dealer, $city,$recep, $comments,$lat,$lng,$address,$employee_id,$image_name,$company_id]);

        $bug = 0;
}
catch(\Exception $e){
DB::rollback();
print($e);
}

if($bug == 0){

echo "1";
}else {
echo "0";
}
}


public function storemisspunch2(Request $request)
{ 
    if ($request->employee_id == 88) {
        echo "1";
    } else {
        if ($request->miss_punch_type != "--Select Miss type--" && $request->miss_punch_time != "") {
            try {
                $selIinfo = $this->commonRepository->getEmployeeDetails($request->employee_id);
                $miss_punch_date = dateConvertFormtoDB($request->miss_punch_date);
                $request_date = dateConvertFormtoDB($request->request_date);
                $expected_date = date('Y-m-d', strtotime('-1 day', strtotime($request_date)));
                $current_month = date('m');
                $current_year = date('Y');
                $miss_punch_count = DB::table('employee_misspunch')
                ->where('employee_id', $request->employee_id)
                ->whereMonth('miss_punch_date', $current_month) // Filter by current month
                ->whereYear('miss_punch_date', $current_year)   // Filter by current year
                ->whereIn('miss_punch_type', ['in', 'out'])     // Assuming 'in' and 'out' are miss punch types
                ->count();

                // if ($miss_punch_date !== $expected_date) {
                //     echo "2";
                // } else 
                if ($miss_punch_count > 4) {
                    echo "3";
                } else {
                    $miss_punch_time = date("H:i:s", strtotime($request->miss_punch_time));

                    $data = [
                        'status' => 1,
                        'employee_id' => $request->employee_id,
                        'finger_id' => $request->finger_id,
                        'request_date' => $request_date,
                        'miss_punch_type' => $request->miss_punch_type,
                        'miss_punch_date' => $miss_punch_date,
                        'miss_punch_time' => $miss_punch_time,
                        'remark' => $request->remarks,
                    ];

                    $email = $selIinfo->email;
                    $cmpid = $selIinfo->company_id;
                    $allUsers = CompanyMaster::where('company_id', $cmpid)
                        ->orderBy('company_id', 'desc')
                        ->first();
                    $emailcc = $allUsers->company_email;
                    $name = $selIinfo->first_name . " " . $selIinfo->last_name . " (" . $selIinfo->emp_code . ")";

                    $mailsend = $this->AppMailController->mail_attendance_update(
                        $name,
                        $email,
                        $request->request_date,
                        $request->miss_punch_date,
                        $miss_punch_time,
                        $request->miss_punch_type,
                        $request->remarks,
                        $emailcc
                    );

                    DB::table('employee_misspunch')->insert($data);
                    DB::commit();

                    $bug = 0;
                }
            } catch (\Exception $e) {
                print($e);
                DB::rollback();
                $bug = 1;
            }

            if ($bug == 0) {
                echo "1";
            } else {
                echo "0";
            }
        } else {
            echo "0";
        }
    }
}

}
