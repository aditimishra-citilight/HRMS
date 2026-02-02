<?php

namespace App\Http\Controllers\Attendance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Employee;
use App\Model\EmployeeMissPunch;
use App\Model\EmployeeAttendance;
use App\Repositories\CommonRepository;
use App\Lib\Enumerations\UserStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Http\Controllers\MailController;
use Mail;

class MisspunchApplicationController extends Controller
{
    protected $commonRepository;
    protected $MailController;
  
    public function __construct(CommonRepository $commonRepository,MailController $mailcontroller){
      $this->commonRepository = $commonRepository;
      $this->MailController = $mailcontroller;
    }
    public function misspunch(){
        $results = EmployeeMissPunch::with(['employee','approveBy','rejectBy'])
        ->where('employee_id', session('logged_session_data.employee_id'))
        ->orderBy('id', 'desc')
        ->paginate(10);
        //  $results = WorkShift::orderBy('work_shift_id','desc')->get();
       // $employeeList =  $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
      
          return view('admin.attendance.misspunch.index',['results' => $results]);
      }  
      public function create(){
        $getEmployeeInfo    = $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
      //  var_dump($employeeList);exit;
        //var_dump($getEmployeeInfo);exit;
        return view('admin.attendance.misspunch.Applymisspunch',['getEmployeeInfo' => $getEmployeeInfo  ]);
    
    
    }
      public function application(){
        // $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('department_id','12')
        // ->where('status',UserStatus::$ACTIVE)
        // ->where('company_id', session('logged_session_data.company_id'))
        // ->get()->toArray();
        $hasSupervisorWiseEmployee = Employee::select('employee_id')->where('status','1')->where('supervisor_id',session('logged_session_data.employee_id'))
        ->get()->toArray();
       // var_dump($hasSupervisorWiseEmployee);exit;
        if(count($hasSupervisorWiseEmployee) == 0 ){
            $results = [];
          }else {
        $results = EmployeeMissPunch::select(DB::raw('employee.first_name,employee.last_name,employee.supervisor_id,employee_misspunch.*'))->with(['employee'])
        ->Join('employee', 'employee.employee_id', '=','employee_misspunch.employee_id')
        ->where('employee.company_id', session('logged_session_data.company_id')) 
        ->whereYear('request_date', date("Y"))
        //->whereMonth('request_date', date("m"))
        ->whereIn('employee.employee_id',array_values($hasSupervisorWiseEmployee))
     // ->where('employee_misspunch.status','1') 
      ->groupBy('request_date','employee.employee_id', 'employee_misspunch.id') 
        ->orderBy('id', 'desc')
        ->get();
          }
         // var_dump($results);exit;
        //  $results = WorkShift::orderBy('work_shift_id','desc')->get();
       // $employeeList =  $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
      
          return view('admin.attendance.misspunch.misspunchApplicationList',['results' => $results]);
      }
     

      public function viewDetails($id){
        DB::beginTransaction();
        $results  = EmployeeMissPunch::with(['employee'=>function($q){
            $q->with(['designation']);
        }])->where('id',$id)->where('status',1)->first();
  
        if(!$results){
            return response()->view('errors.404', [], 404);
        }
  
        //$currentBalance        = $this->leaveRepository->calCulateEmployeeLeaveBalance($leaveApplicationData->leave_type_id,$leaveApplicationData->employee_id);
        return view('admin.attendance.misspunch.viewDetails',['results' => $results]);
    }
    public function store(Request $request){
        $current_month=date("m");
        $curre= date('m',strtotime(dateConvertFormtoDB($request->miss_punch_date)));
       //   $data = EmployeeMissPunch::findOrFail($id);
         // $getdata = EmployeeMissPunch::findOrFail($id);
      //$selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);
          if($request->miss_punch_type=='0')
          {
            return redirect()->back()->with('error', 'Select miss punch type, Please try again.');
          }
          else if($request->miss_punch_date=='')
          {
            return redirect()->back()->with('error', 'Select miss punch date, Please try again.');
          }
          else if($curre!=$current_month)
          {
            return redirect()->back()->with('error', 'Please select current month date, Please try again.');
          }
          else if($request->miss_punch_time=='')
          {
            return redirect()->back()->with('error', 'Select miss punch time, Please try again.');
          }
      
      
          try{
            $selIinfo    = $this->commonRepository->getEmployeeDetails($request->employee_id);
      
            // $input['miss_punch_time']=date("H:i:s", strtotime($request->miss_punch_time));
            $miss_punch_date=dateConvertFormtoDB($request->miss_punch_date);
            $miss_punch_time=date("H:i:s", strtotime($request->miss_punch_time));
            // $input['miss_punch_date']=date("Y-m-D", strtotime($request->miss_punch_date));
            $data=array('status'=>1,'employee_id'=>$request->employee_id,"finger_id"=>$request->finger_id,"request_date"=>$request->request_date,"miss_punch_type"=>$request->miss_punch_type
            ,"miss_punch_date"=>$miss_punch_date,"miss_punch_time"=>$miss_punch_time,"remark"=>$request->remarks);
            $email=$selIinfo->email;
            $name=$selIinfo->first_name." ".$selIinfo->last_name."( ".$selIinfo->emp_code." )";
            $mailsend=$this->MailController->mail_attendance_update($name,$email,$request->request_date,$request->miss_punch_date,$miss_punch_time,$request->miss_punch_type,$request->remarks);
           // var_dump($data);exit;
            DB::table('employee_misspunch')->insert($data);
           // EmployeeMissPunch::insert($input);
             DB::commit();
          //  var_dump($selIinfo);exit;
       //    $mailsend=$this->MailController->approvereject($name,$request->status,$frmdate,$todate,$duration,$purpose,$leave_name,$remark,$appdis,$email);
          //
        $bug = 0;
      
             
          }
          catch(\Exception $e){
            DB::rollback();
           var_dump($e);
             // $bug = $e->errorInfo[1];
           //  DB::rollback();
               $bug = 1;
          }
          if($bug==0){
             
                 return redirect('misspunch')->with('success', 'Miss Punch application Added successfully. ');
             
          }else {
              return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
          }
      
      }
      public function update(Request $request,$id){

        $data = EmployeeMissPunch::findOrFail($id);
        $getdata = EmployeeMissPunch::findOrFail($id);
    $selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);
    $approval    = $this->commonRepository->getEmployeeDetails(session('logged_session_data.employee_id'));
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
            $approve_by      = session('logged_session_data.employee_id');
            $punchdata['finger_print_id']=$getdata['finger_id'];
            $punchdata['in_out_time']= dateConvertFormtoDB($punchdate). ' ' .date("H:i:s", strtotime($miss_punch_time));
            $aprej=1;
           
          
      
        }else{
            $reject_date      = date('Y-m-d');
            $reject_by        = session('logged_session_data.employee_id');
            $aprej=0;
        }
        try{
          $email=$selIinfo->email;
          $name=$selIinfo->first_name." ".$selIinfo->last_name."( ".$selIinfo->emp_code." )";
          if( $aprej==1)
          {
          $mailsend=$this->MailController->mail_attendance_approved($name,$email,$requestdate,$punchdate,$miss_punch_time,$punch_type,$remark);
          DB::update('update employee_misspunch set approve_date = ?,approve_by=?, status=?,ownerremark=? where id = ?',[$approve_date,$approve_by,$request->status,$remark,$id]);
          }
          else {
            $mailsend=$this->MailController->mail_attendance_reject($name,$email,$requestdate,$punchdate,$miss_punch_time,$punch_type,$remark);
            DB::update('update employee_misspunch set reject_date = ?,reject_by=?, status=?,ownerremark=? where id = ?',[$reject_date,$reject_by,$request->status,$remark,$id]);
          }
          //$remark=$input['remarks'];
      $appdis=$approval->first_name." ".$approval->last_name;
    
      $email=$selIinfo->email;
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
               return redirect('misspunch/application')->with('success', 'Miss Punch application approved successfully. ');
            }else{
                return redirect('misspunch/application')->with('success', 'Miss Punch application reject successfully. ');
            }
        }else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    
    }
    public function MisspunchReport(Request $request){
        $employeeget = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',$request->employee_id)->get();
            $employeeList = Employee::where('status',UserStatus::$ACTIVE)
            ->where('company_id',session('logged_session_data.company_id'))
            ->get();
            
            $results = [];
            if($_POST) {
              if($request->employee_id==NULL)
              {
                $start=dateConvertFormtoDB($request->from_date);
                $end=dateConvertFormtoDB($request->to_date);
                  $results = EmployeeMissPunch::select(DB::raw('employee.first_name,employee.last_name,employee_misspunch.*'))->with(['employee'])
                  ->Join('employee', 'employee.employee_id', '=','employee_misspunch.employee_id')
                  ->whereBetween('request_date', [$start, $end])
                  ->where('employee.company_id', session('logged_session_data.company_id'))
      
                  ->orderBy('id', 'desc')
                  ->get();
              }
              else {
              $start=dateConvertFormtoDB($request->from_date);
            $end=dateConvertFormtoDB($request->to_date);
              $results = EmployeeMissPunch::with(['employee'])
              ->whereBetween('request_date', [$start, $end])
              ->where('employee_id',$request->employee_id)
              ->orderBy('id', 'desc')
              ->paginate(10);
                  }
                }
        // $shift_id;
        // foreach($employeeget as $empinfo)
        // {
        //   $shift_id=$empinfo->work_shift_id;
        // }
        //     $results = [];
        //     if($_POST) {
        //         $results = $this->attendanceRepository->getEmployeeMonthlyAttendance(dateConvertFormtoDB($request->from_date), dateConvertFormtoDB($request->to_date),$request->employee_id,$shift_id);
        //     }
        //     return view('admin.attendance.report.monthlyAttendance',['results' => $results,'employeeList' => $employeeList,'from_date'=>$request->from_date,'to_date'=>$request->to_date,'employee_id'=>$request->employee_id]);
        return view('admin.attendance.report.misspunchReport',['results' => $results,'employeeList' => $employeeList,'employee_id'=>$request->employee_id]);
           
      }
}