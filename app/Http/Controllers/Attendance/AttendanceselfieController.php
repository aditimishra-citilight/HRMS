<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Requests\WorkShiftRequest;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Model\WorkShift;
use App\Model\Employee;
use App\Model\EmployeeSelfieAttendance;
use App\Model\AttendanceApproval;
use Illuminate\Support\Facades\DB;
use App\Repositories\CommonRepository;
use App\Http\Controllers\MailController;
use App\Model\EmployeeAttendance;

use Carbon\Carbon;


class AttendanceselfieController extends Controller
{
    protected $commonRepository;
    protected $MailController;
  
    public function __construct(CommonRepository $commonRepository,MailController $mailcontroller){
      $this->commonRepository = $commonRepository;
      $this->MailController = $mailcontroller;
    }
    public function selfieindex(){

        $results = EmployeeSelfieAttendance::where('company_id', session('logged_session_data.company_id'))
        ->get();
        return view('admin.attendance.attendanceapproval.selifeindex',['results' => $results]);
    }
    public function approvalapplication(){
        $hasSupervisorWiseEmployee;
        $hasSupervisorWiseEmployee       = Employee::select('finger_id')->where('supervisor_id',session('logged_session_data.employee_id'))->get()->toArray();
        //$results = EmployeeSelfieAttendance::where('company_id', session('logged_session_data.company_id'))
       // $results = AttendanceApprove::where('company_id', 1)
        $results = AttendanceApproval::select(DB::raw('employee.first_name,employee.last_name,employee_attendance_check.*'))
        ->Join('employee', 'employee.finger_id', '=','employee_attendance_check.finger_print_id')
        ->whereIn('finger_print_id',array_values($hasSupervisorWiseEmployee))
        ->orderBy('in_out_time', 'desc')
        ->get();
        return view('admin.attendance.attendanceapproval.index',['results' => $results]);
    }
//    
public function update(Request $request ){

    $data = AttendanceApproval::findOrFail($request->id);
    $getdata = AttendanceApproval::findOrFail($request->id);
//$selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);
//$approval    = $this->commonRepository->getEmployeeDetails(session('logged_session_data.employee_id'));
//$name=$selIinfo->first_name." ".$selIinfo->last_name;
       //  $results = LeaveType::OrderBy('leave_type_id','desc')->where('leave_type_id','=',$data['leave_type_id'])->get();

//var_dump($data);
$punchdate=$getdata['in_out_time'];

//$todate=Date('l jS \of F Y',strtotime($data['application_to_date']));
//$duration=$data['number_of_day'];
      $aprej=0;

   //var_dump($request->status );exit;
    if($request->status == 1) {

       $approve_date     = date('Y-m-d');
        $approve_by      = session('logged_session_data.employee_id');
        $punchdata['finger_print_id']=$getdata['finger_print_id'];
        $punchdata['in_out_time']= $punchdate;
        $aprej=1;
       
      
  
    }else{
        $reject_date      = date('Y-m-d');
        $reject_by        = session('logged_session_data.employee_id');
        $aprej=0;
    }
    try{
     // $email=$selIinfo->email;
     // $name=$selIinfo->first_name." ".$selIinfo->last_name."( ".$selIinfo->emp_code." )";
      if( $aprej==1)
      {
    //  $mailsend=$this->MailController->mail_attendance_approved($name,$email,$requestdate,$punchdate,$miss_punch_time,$punch_type,$remark);
      DB::update('update employee_attendance_check set check_type = ?  where employee_attendance_id = ?',[$request->status,$request->id]);
      }
      else {
       // $mailsend=$this->MailController->mail_attendance_reject($name,$email,$requestdate,$punchdate,$miss_punch_time,$punch_type,$remark);
        DB::update('update employee_attendance_check set check_type = ?  where employee_attendance_id = ?',[$request->status,$request->id]);
      }
      //$remark=$input['remarks'];
  //$appdis=$approval->first_name." ".$approval->last_name;

 // $email=$selIinfo->email;
 // DB::update('update employee_misspunch set approve_date = ?,approve_by=?, status=? where id = ?',[$approve_date,$approve_by,$request->status,$id]);
      //  $data->update($input);
      if($request->status == 1) {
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
           return redirect('selifeattendance/')->with('success', 'Attendance  approved successfully. ');
        }else{
            return redirect('selifeattendance/')->with('success', 'Attendance reject successfully. ');
        }
    }else {
        return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
    }

}


public function editselife($id){
    $editModeData   = EmployeeSelfieAttendance::findOrFail($id);
    $shift = DB::table('week')
    ->selectRaw('*')
    ->get();
    $employeeList = Employee::where('status',1)
    ->where('company_id', session('logged_session_data.company_id'))
    ->get();
    return view('admin.attendance.attendanceapproval.attendanceselife',['editModeData' => $editModeData,'shifts' => $shift,'employeeList'=>$employeeList]);
}
public function createselife(){
    $shift = DB::table('week')
->selectRaw('*')
->get();
$employeeList = Employee::where('status',1)
->where('company_id', session('logged_session_data.company_id'))
->get();
//  var_dump($shift );exit;
    return view('admin.attendance.attendanceapproval.attendanceselife',['shifts' => $shift,'employeeList'=>$employeeList]);
}
public function storeselife(REQUEST $request){
    $input = $request->all();
    $employee_id=$input['employee_id'];
    $groupname=$input['groupname'];
    $input['employee_id']=implode(",",$employee_id);
    $input['company_id']=session('logged_session_data.company_id');
   // var_dump($weekoff_day);exit;
    try{
        EmployeeSelfieAttendance::create($input);
        $bug = 0;
    }
    catch(\Exception $e){
        $bug = $e->errorInfo[1];
        var_dump($e);
    }
    if($bug==0){
        return redirect('selifeattendance/selfieindex')->with('success', 'Selife Employee successfully saved.');
    }else {
        return redirect('selifeattendance/selfiecreate')->with('error', 'Something Error Found !, Please try again.');
    }
}

public function updateselfie(Request $request,$id) {

    $data               = EmployeeSelfieAttendance::findOrFail($id);
    $input              = $request->all();
    $employee_id=$input['employee_id'];
    $groupname=$input['groupname'];
    $input['employee_id']=implode(",",$employee_id);
    $input['company_id']=session('logged_session_data.company_id');
   // var_dump($weekoff_day);exit;
    try{
        $data->update($input);
        $bug = 0;
    }
    catch(\Exception $e){
        $bug = $e->errorInfo[1];
        var_dump($e);
    }
    if($bug==0){
        return redirect('selifeattendance/selfieindex')->with('success', 'successfully Updated.');
    }else {
        return redirect('selifeattendance/selfiecreate')->with('error', 'Something Error Found !, Please try again.');
    }
}
}