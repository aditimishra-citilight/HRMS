<?php

namespace App\Http\Controllers\Attendance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Employee;
use App\Model\EmployeeoutdoorPunch;
use App\Model\EmployeeAttendance;
use App\Repositories\CommonRepository;
use App\Lib\Enumerations\UserStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Http\Controllers\MailController;
use Mail;

class OutdoordutyController extends Controller
{
  protected $commonRepository;
  protected $MailController;

  public function __construct(CommonRepository $commonRepository,MailController $mailcontroller){
    $this->commonRepository = $commonRepository;
    $this->MailController = $mailcontroller;
  }

    public function misspunch(){
      $results = EmployeeoutdoorPunch::with(['employee','approveBy','rejectBy'])
      ->where('employee_id', session('logged_session_data.employee_id'))
      ->orderBy('id', 'desc')
      ->paginate(10);
      //  $results = WorkShift::orderBy('work_shift_id','desc')->get();
     // $employeeList =  $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
    
        return view('admin.attendance.outdoorduty.index',['results' => $results]);
    }
    public function misspunchapplication(){
      $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('supervisor_id',session('logged_session_data.employee_id'))->get()->toArray();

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
    
        return view('admin.attendance.outdoorduty.ODApplicationList',['results' => $results]);
    }
    public function viewDetails($id){
      DB::beginTransaction();
      $results  = EmployeeoutdoorPunch::with(['employee'=>function($q){
          $q->with(['designation']);
      }])->where('id',$id)->where('status',1)->first();

      if(!$results){
          return response()->view('errors.404', [], 404);
      }

      //$currentBalance        = $this->leaveRepository->calCulateEmployeeLeaveBalance($leaveApplicationData->leave_type_id,$leaveApplicationData->employee_id);
      return view('admin.attendance.outdoorduty.viewDetails',['results' => $results]);
  }
  public function create(){
    $getEmployeeInfo    = $this->commonRepository->getEmployeeInfo(Auth::user()->user_id);
  //  var_dump($employeeList);exit;
    //var_dump($getEmployeeInfo);exit;
    return view('admin.attendance.outdoorduty.ApplyOD',['getEmployeeInfo' => $getEmployeeInfo  ]);


}
  public function store(Request $request){

 //   $data = EmployeeMissPunch::findOrFail($id);
   // $getdata = EmployeeMissPunch::findOrFail($id);
//$selIinfo    = $this->commonRepository->getEmployeeDetails($data['employee_id']);
    if($request->miss_punch_in_time=='0')
    {
      return redirect()->back()->with('error', 'Select outdoor   in time, Please try again.');
    }
    else if($request->miss_punch_date=='')
    {
      return redirect()->back()->with('error', 'Select outdoor  date, Please try again.');
    }
    else if($request->miss_punch_out_time=='')
    {
      return redirect()->back()->with('error', 'Select outdoor   out time, Please try again.');
    }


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
      $email=$selIinfo->email;
      $semail=$supervisor->email;
      $name=$selIinfo->first_name." ".$selIinfo->last_name."( ".$selIinfo->emp_code." )";
      $sname=$supervisor->first_name." ".$selIinfo->last_name;
     // $outdoor_time=$miss_punch_in_time+" to "+$miss_punch_out_time;
      $mailsend=$this->MailController->send_outdoor($name,$semail,$request->request_date,$miss_punch_dates,$miss_punch_in_time,$miss_punch_out_time,$request->Location,$request->remarks);
     // var_dump($data);exit;
      DB::table('employee_outdoor')->insert($data);
     // EmployeeMissPunch::insert($input);
       DB::commit();
    //  var_dump($selIinfo);exit;
 //   $number_of_day=$miss_punch_in_time+" to "+$miss_punch_out_time;
      
    //
  $bug = 0;

       
    }
    catch(\Exception $e){
      DB::rollback();
    // var_dump($e);
       // $bug = $e->errorInfo[1];
     //  DB::rollback();
         $bug = 1;
    }
    if($bug==0){
       
           return redirect('outdoor')->with('success', 'Outdoor Duty application Added successfully. ');
       
    }else {
        return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
    }

}
  public function update(Request $request,$id){

    $data = EmployeeoutdoorPunch::findOrFail($id);
    $getdata = EmployeeoutdoorPunch::findOrFail($id);
    $selIinfo    = $this->commonRepository->getEmployeeDetails($request->employee_id);

    $supervisor   = $this->commonRepository->getEmployeeDetails($request->supervisor_id);
$approval    = $this->commonRepository->getEmployeeDetails(session('logged_session_data.employee_id'));
    $name=$selIinfo->first_name." ".$selIinfo->last_name;
       //  $results = LeaveType::OrderBy('leave_type_id','desc')->where('leave_type_id','=',$data['leave_type_id'])->get();

//var_dump($data);
$miss_punch_date=date('d/m/Y',strtotime($request->miss_punch_date));
//$miss_punch_time=date("H:i:s", strtotime($request->miss_punch_time));
$miss_punch_in_time=date("H:i:s", strtotime($request->miss_punch_in_time));
$miss_punch_out_time=date("H:i:s", strtotime($request->miss_punch_out_time));


$punchdate = $request->miss_punch_date; // in 'd/m/Y' format
$punch_in_time = $request->miss_punch_in_time; // in 'H:i' or 'H:i:s' format
$punch_out_time = $request->miss_punch_out_time; // in 'H:i' or 'H:i:s' format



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
   //var_dump($request->status );exit;
    if($request->status == 2) {

       $approve_date     = date('Y-m-d');
        $approve_by      = session('logged_session_data.employee_id');
       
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
       
     // $outdoor_time=$miss_punch_in_time+" to "+$miss_punch_out_time;
     $mailsend=$this->MailController->approve_out_reject($name,$email,"2",$request->request_date,$miss_punch_date,$miss_punch_in_time,$miss_punch_out_time,$request->Location,$request->remarks,$oremark);
     DB::update('update employee_outdoor set approve_date = ?,approve_by=?, status=?,ownerremark=? where id = ?',[$approve_date,$approve_by,$request->status,$oremark,$id]);
      }
      else {
        $mailsend=$this->MailController->approve_out_reject($name,$email,"2",$request->request_date,$miss_punch_date,$miss_punch_in_time,$miss_punch_out_time,$request->Location,$request->remarks,$oremark);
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
           return redirect('outdoor/outdoorapplication')->with('success', 'Outdoor Duty application approved successfully. ');
        }else{
            return redirect('outdoor/outdoorapplication')->with('success', 'Outdoor Duty application reject successfully. ');
        }
    }else {
        return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
    }

 }
// public function MisspunchReport(Request $request){
//   $employeeget = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',$request->employee_id)->get();
//       $employeeList = Employee::where('status',UserStatus::$ACTIVE)->get();
      
//       $results = [];
//       if($_POST) {
//         $start=dateConvertFormtoDB($request->from_date);
//       $end=dateConvertFormtoDB($request->to_date);
//         $results = EmployeeMissPunch::with(['employee'])
//         ->whereBetween('request_date', [$start, $end])
//         ->where('employee_id',$request->employee_id)
//         ->orderBy('id', 'desc')
//         ->paginate(10);
//             }
//   // $shift_id;
//   // foreach($employeeget as $empinfo)
//   // {
//   //   $shift_id=$empinfo->work_shift_id;
//   // }
//   //     $results = [];
//   //     if($_POST) {
//   //         $results = $this->attendanceRepository->getEmployeeMonthlyAttendance(dateConvertFormtoDB($request->from_date), dateConvertFormtoDB($request->to_date),$request->employee_id,$shift_id);
//   //     }
//   //     return view('admin.attendance.report.monthlyAttendance',['results' => $results,'employeeList' => $employeeList,'from_date'=>$request->from_date,'to_date'=>$request->to_date,'employee_id'=>$request->employee_id]);
//   return view('admin.attendance.report.misspunchReport',['results' => $results,'employeeList' => $employeeList,'employee_id'=>$request->employee_id]);
     
// }
public function OutdoorReport(Request $request){
  $employeeget = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',$request->employee_id)->get();
      $employeeList = Employee::where('status',UserStatus::$ACTIVE)
      ->where('company_id',session('logged_session_data.company_id'))
      ->get();
      
      $results = [];
      if($_POST) {
       if($request->employee_id=="0")
       {
          $start=dateConvertFormtoDB($request->from_date);
          $end=dateConvertFormtoDB($request->to_date);
            $results = EmployeeoutdoorPunch::select(DB::raw('employee.first_name,employee.last_name,employee_outdoor.*'))->with(['employee'])
            ->Join('employee', 'employee.employee_id', '=','employee_outdoor.employee_id')
            ->whereBetween('request_date', [$start, $end])
            ->where('employee.company_id', session('logged_session_data.company_id'))

            ->orderBy('id', 'desc')
            ->get();
        }
        else {
          $start=dateConvertFormtoDB($request->from_date);
          $end=dateConvertFormtoDB($request->to_date);
            $results = EmployeeoutdoorPunch::with(['employee'])
          
            ->where('employee_id', $request->employee_id)
            ->whereBetween('request_date', [$start, $end])
            ->orderBy('id', 'desc')
            ->get();
        }
      //   else {
      //   $start=dateConvertFormtoDB($request->from_date);
      // $end=dateConvertFormtoDB($request->to_date);
      //   $results = EmployeeoutdoorPunch::with(['employee'])
      //   ->whereBetween('request_date', [$start, $end])
      //   ->where('employee_id',$request->employee_id)
      //   ->orderBy('id', 'desc')
      //   ->paginate(10);
      //       }
          }
       //   var_dump( $request->from_date);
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
  return view('admin.attendance.report.outdoorReport',['results' => $results,'employeeList' => $employeeList,'employee_id'=>$request->employee_id,'from_date'=>$request->from_date,'to_date'=>$request->to_date]);
     
}
}
