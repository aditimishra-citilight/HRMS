<?php

namespace App\Http\Controllers\User;

use App\Model\EmployeeEducationQualification;

use App\Repositories\AttendanceRepository;

use App\Http\Controllers\Controller;

use App\Model\EmployeePerformance;

use Illuminate\Support\Facades\DB;

use App\Model\EmployeeExperience;

use App\Model\LeaveApplication;
use App\Lib\Enumerations\LeaveStatus;
use App\Repositories\LeaveRepository;

use App\Model\EmployeeAward;

use Illuminate\Http\Request;

use App\Model\Termination;

use App\Model\Department;

use App\Model\Employee;

use App\Model\Warning;

use App\Model\Notice;

use App\Model\LeaveType;
use App\Repositories\CommonRepository;
use App\Traits\SafeStoredProcedureTrait;
use Mail;

use DateTime;
use DatePeriod;
use DateInterval;
class HomeController extends Controller
{
    use SafeStoredProcedureTrait;

    protected $employeePerformance,$leaveApplication,$notice,$employeeExperience,$department,$employee,$employeeAward,$attendanceRepository,$warning,$termination,$leaveRepository, $commonRepository;

    function __construct(
                        EmployeePerformance $employeePerformance,
                        LeaveApplication $leaveApplication,
                        Notice $notice,EmployeeExperience
                        $employeeExperience,Department
                        $department,Employee $employee,EmployeeAward
                        $employeeAward,AttendanceRepository $attendanceRepository,
                        Warning $warning,Termination $termination,LeaveRepository $leaveRepository,CommonRepository $commonRepository
                     )
    {
        $this->employeePerformance  = $employeePerformance;
        $this->leaveApplication     = $leaveApplication;
        $this->notice               = $notice;
        $this->employeeExperience   = $employeeExperience;
        $this->department           = $department;
        $this->employee             = $employee;
        $this->employeeAward        = $employeeAward;
        $this->attendanceRepository = $attendanceRepository;
        $this->warning              = $warning;
        $this->termination          = $termination;
		$this->leaveRepository 		= $leaveRepository;
        $this->commonRepository = $commonRepository;
    }


    public function index()
    {


        if(session('logged_session_data.role_id') != 1 && session('logged_session_data.role_id') != 13){
			$employeeget = Employee::where('employee_id',session('logged_session_data.employee_id'))
            ->where('company_id',session('logged_session_data.company_id'))
            ->get();
			$shift_id = 0;
			foreach($employeeget as $empinfo)
			{
				$shift_id=$empinfo->work_shift_id;
			}
            $attendanceData = $this->attendanceRepository->getEmployeeMonthlyAttendance( date("Y-m-01"),date("Y-m-d"),session('logged_session_data.employee_id'),$shift_id,session('logged_session_data.company_id'));
            if (empty($attendanceData) && method_exists($this->attendanceRepository, 'getEmployeeMonthlyAttendanceSimple')) {
                $attendanceData = $this->attendanceRepository->getEmployeeMonthlyAttendanceSimple(date("Y-m-01"), date("Y-m-d"), session('logged_session_data.employee_id'));
            }
            if (empty($attendanceData)) {
                $from_date = date("Y-m-01");
                $to_date = date("Y-m-d");
                $emp_id = session('logged_session_data.employee_id');
                $workingDates = [];
                $target = strtotime($from_date);
                $end = strtotime($to_date);
                $today = strtotime(date('Y-m-d'));
                while ($target <= $end) {
                    $dayName = date("l", $target);
                    if ($dayName !== 'Saturday' && $dayName !== 'Sunday' && $target <= $today) {
                        $workingDates[] = date('Y-m-d', $target);
                    }
                    $target += (60 * 60 * 24);
                }
                if (!empty($workingDates)) {
                    $emp = Employee::where('employee_id', $emp_id)->first();
                    $fullName = $emp ? trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')) : '';
                    $deptName = ($emp && $emp->department_id) ? (\App\Model\Department::find($emp->department_id)->department_name ?? '') : '';
                    $fingerId = $emp ? ($emp->finger_id ?? '') : '';
                    try {
                        $leaveRecords = $this->leaveRepository->getEmployeeLeaveRecord($from_date, $to_date, $emp_id) ?? [];
                    } catch (\Throwable $e) {
                        $leaveRecords = [];
                    }
                    if (empty($leaveRecords) && method_exists($this->attendanceRepository, 'getEmployeeLeaveRecord')) {
                        try {
                            $leaveRecords = $this->attendanceRepository->getEmployeeLeaveRecord($from_date, $to_date, $emp_id);
                        } catch (\Throwable $e) {
                            $leaveRecords = [];
                        }
                    }
                    $leaveRecords = is_array($leaveRecords) ? $leaveRecords : [];
                    foreach ($workingDates as $data) {
                        $attendanceData[] = [
                            'employee_id' => $emp_id,
                            'fullName' => $fullName,
                            'department_name' => $deptName,
                            'finger_print_id' => $fingerId,
                            'date' => $data,
                            'working_time' => '',
                            'in_time' => '',
                            'out_time' => '',
                            'dayname' => '',
                            'shift_id' => '',
                            'lateCountTime' => '',
                            'ifLate' => '',
                            'totalLateTime' => '',
                            'workingHour' => '',
                            'action' => in_array($data, $leaveRecords) ? 'Leave' : 'Absent',
                        ];
                    }
                }
            }

            $employeePerformance =  $this->employeePerformance->select('employee_performance.*',DB::raw('AVG(employee_performance_details.rating) as rating'))
                ->with(['employee'=>function($d){
                    $d->with('department');
                }])
                ->join('employee_performance_details','employee_performance_details.employee_performance_id','=','employee_performance.employee_performance_id')
                ->where('month', function($query){
                    $query->select(DB::raw('MAX(`month`) AS month'))->from('employee_performance');
                })->where('employee_performance.status',1)->groupBy('employee_id')->get();

            $employeeTotalAward = $this->employeeAward
                                 ->select(DB::raw('count(*) as totalAward'))
                                 ->where('employee_id',session('logged_session_data.employee_id'))
                                 ->whereBetween('month',[date("Y-01"),date("Y-12")])
                                 ->first();

            $notice = $this->notice->with('createdBy')->orderBy('notice_id','DESC')->where('company_id',session('logged_session_data.company_id'))->where('status','Published')->get();

            $terminationData = $this->termination->with('terminateBy')->where('terminate_to',session('logged_session_data.employee_id'))->first();

            $hasSupervisorWiseEmployee       = $this->employee->select('employee_id')->where('supervisor_id',session('logged_session_data.employee_id'))->get()->toArray();
            if(count($hasSupervisorWiseEmployee) == 0 ){
                $leaveApplication = [];
            }else {
                $leaveApplication  = $this->leaveApplication->with(['employee','leaveType'])
                ->whereYear('application_date', date("Y"))
                    ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
                    ->where('status',1)
                
                    ->orderBy('status','asc')
                    ->orderBy('leave_application_id','desc')
                    ->get();
            }

            $employeeInfo = $this->employee->with('designation')->where('employee_id',session('logged_session_data.employee_id'))->first();
            $companyInfo = $this->employee->with('designation')->where('employee_id',session('logged_session_data.employee_id'))->first();


            $employeeTotalLeave = $this->leaveApplication->select(DB::raw('IFNULL(SUM(number_of_day), 0) as totalNumberOfDays'))
                                ->where('employee_id',session('logged_session_data.employee_id'))
                                ->where('status',2)
                                ->whereBetween('approve_date',[date("Y-01-01"),date("Y-12-31")])
                                ->first();

            $warning = $this->warning->with(['warningBy'])->where('warning_to',session('logged_session_data.employee_id'))->get();

            // date of birth in this month 

        $firstDayThisMonth = date('Y-m-d');
        $lastDayThisMonth  = date("Y-m-d", strtotime("+1 month", strtotime($firstDayThisMonth)));

        $from_date_explode = explode('-', $firstDayThisMonth);
        $from_day = $from_date_explode[2];
        $from_month = $from_date_explode[1];
        $concatFormDayAndMonth = $from_month.'-'.$from_day;

        $to_date_explode = explode('-', $lastDayThisMonth);
        $to_day = $to_date_explode[2];
        $to_month = $to_date_explode[1];
        $concatToDayAndMonth = $to_month.'-'.$to_day;

       //  $upcoming_birtday =  Employee::orderBy('date_of_birth','desc')->whereRaw("DATE_FORMAT(date_of_birth, '%m-%d') >= '".$concatFormDayAndMonth."' AND DATE_FORMAT(date_of_birth, '%m-%d') <= '".$concatToDayAndMonth."' ")->get();
         $upcoming_birtday =  Employee::whereRaw("DATE_ADD(date_of_birth, INTERVAL YEAR(CURDATE())-YEAR(date_of_birth) + IF(DAYOFYEAR(CURDATE()) > DAYOFYEAR(date_of_birth),1,0)YEAR) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)")
			->where('status',1)
            ->where('company_id',session('logged_session_data.company_id'))
            ->orderBy(DB::raw("MONTH(date_of_birth),DAY(date_of_birth)"))
			->get();
		$year=DATE('Y');
		$date=DATE('Y-m-d');
		$month=DATE('m');
		
    //Get the first day of the month.
   

		 //$holiday =("SELECT from_date,comment from holiday_details  where YEAR(from_date)='$year' and MONTH(from_date)='$month' ")  ;
		 $holiday =("select *from holiday_details WHERE YEARWEEK(from_date)= YEARWEEK(now()) and company_id='".session('logged_session_data.company_id')."'  ")  ;
		 $result = DB::select(DB::raw($holiday));
		 $Leave  =$this->summaryReportDataFormat(session('logged_session_data.employee_id'));
            $data = [
                'attendanceData'          => $attendanceData,
                'employeePerformance'     => $employeePerformance,
                'employeeTotalAward'      => $employeeTotalAward,
                'notice'                  => $notice,
                'leaveApplication'        => $leaveApplication,
                'employeeInfo'            => $employeeInfo,
                'employeeTotalLeave'      => $employeeTotalLeave,
                'warning'                 => $warning,
                'terminationData'         => $terminationData,
                'upcoming_birtday'        => $upcoming_birtday,
				'holiday' 		    	  => $result,
				'Leave' 		    	  => $Leave,
            ];

            return view('admin.generalUserHome',$data);
        }

            else if(session('logged_session_data.role_id') == 15) 
            {
                
        $hasSupervisorWiseEmployee       = $this->employee->select('employee_id')->where('supervisor_id',session('logged_session_data.employee_id'))->get()->toArray();
        if(count($hasSupervisorWiseEmployee) == 0 ){
            $leaveApplication = [];
        }else {
            $leaveApplication  = $this->leaveApplication->with(['employee','leaveType'])
            ->whereYear('application_date', date("Y"))
                ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
             
                ->where('status',1)
                ->orderBy('status','asc')
                ->orderBy('leave_application_id','desc')
                ->get();
        }

        $date            = date('Y-m-d');
        $attendanceData  = $this->safeCallStoredProcedure('SP_DailyAttendance', [$date, session('logged_session_data.company_id')]);
        $totalEmployee   = $this->employee->where('company_id',session('logged_session_data.company_id'))->where('status',1)->count();
        $totalDepartment = $this->department ->where('company_id',session('logged_session_data.company_id'))->count();

        $employeePerformance =  $this->employeePerformance->select('employee_performance.*',DB::raw('AVG(employee_performance_details.rating) as rating'))
                                ->with(['employee'=>function($d){
                                    $d->with('department');
                                }])
                                ->join('employee_performance_details','employee_performance_details.employee_performance_id','=','employee_performance.employee_performance_id')
                                ->where('month', function($query){
                                    $query->select(DB::raw('MAX(`month`) AS month'))->from('employee_performance');
                                })->where('employee_performance.status',1)->groupBy('employee_id')->get();

        $employeeAward = $this->employeeAward->with(['employee'=>function($d){
                            $d->with('department');
                        }])->limit(10)->orderBy('employee_award_id','DESC')->get();

        $notice = $this->notice->with('createdBy')->where('company_id',session('logged_session_data.company_id'))->orderBy('notice_id','DESC')->where('status','Published')->get();

         
               // date of birth in this month 

        $firstDayThisMonth = date('Y-m-d');
        $lastDayThisMonth  = date("Y-m-d", strtotime("+1 month", strtotime($firstDayThisMonth)));

        $from_date_explode = explode('-', $firstDayThisMonth);
        $from_day = $from_date_explode[2];
        $from_month = $from_date_explode[1];
        $concatFormDayAndMonth = $from_month.'-'.$from_day;

        $to_date_explode = explode('-', $lastDayThisMonth);
        $to_day = $to_date_explode[2];
        $to_month = $to_date_explode[1];
        $concatToDayAndMonth = $to_month.'-'.$to_day;

       //  $upcoming_birtday =  Employee::orderBy('date_of_birth','desc')->whereRaw("DATE_FORMAT(date_of_birth, '%m-%d') >= '".$concatFormDayAndMonth."' AND DATE_FORMAT(date_of_birth, '%m-%d') <= '".$concatToDayAndMonth."' ")->get();
       $upcoming_birtday =  Employee::whereRaw("DATE_ADD(date_of_birth, INTERVAL YEAR(CURDATE())-YEAR(date_of_birth) + IF(DAYOFYEAR(CURDATE()) > DAYOFYEAR(date_of_birth),1,0)YEAR) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)")
       ->where('status',1)
       ->where('company_id',session('logged_session_data.company_id'))
       ->orderBy(DB::raw("MONTH(date_of_birth),DAY(date_of_birth)"))
       ->get();
		$year=DATE('Y');
		$month=DATE('m');
		 $holiday =("SELECT from_date,comment from holiday_details  WHERE YEARWEEK(from_date)= YEARWEEK(now())")  ;
		 $result = DB::select(DB::raw($holiday));
         $leaveData1  = DB::table("leave_application")->select(DB::raw(" application_from_date as leavedate,DATE_FORMAT(leave_application.application_from_date , '%d/%m')as `date`,(leave_application.employee_id) as `leave` "))
         ->join('employee','employee.employee_id','=','leave_application.employee_id')
         ->where('leave_application.application_from_date', '>=', DB::raw('date(now())  and leave_application.application_to_date <=date(now()) '))
         ->where('employee.company_id',session('logged_session_data.company_id'))
         ->where('leave_application.status',2);
         $leaveData  = DB::table("leave_application")->select(DB::raw(" application_to_date as leavedate,DATE_FORMAT(leave_application.application_to_date , '%d/%m')as `date`,(leave_application.employee_id) as `leave` "))
         ->join('employee','employee.employee_id','=','leave_application.employee_id')
         ->where('leave_application.application_from_date', '>=', DB::raw('date(now())  and leave_application.application_to_date <=date(now()) '))
         ->where('employee.company_id',session('logged_session_data.company_id'))
         ->where('leave_application.status',2)
         ->union($leaveData1)
          ->get();
          $today=date("Y-m-d");
          $count=0;
          foreach ($leaveData as $lData)
  {
     // echo ($lData->leavedate." ".$date);
     //echo $lData->leavedate;
    if($lData->leavedate==$today)
    {
   
         $count++;
      
    }
    
  }
        $data = [
            'attendanceData'    =>$attendanceData,
            'totalEmployee'     =>$totalEmployee,
            'totalDepartment'   =>$totalDepartment,
            'totalAttendance'   =>count($attendanceData),
            'totalAbsent'       =>$totalEmployee - count($attendanceData)-$count,
            'employeePerformance'  =>$employeePerformance,
            'employeeAward'     =>$employeeAward,
            'notice'            =>  $notice,
            'leaveApplication'  =>  $leaveApplication,
            'upcoming_birtday'  =>  $upcoming_birtday,
            'holiday' 		    =>  $result,
            'totalLeave' 		    =>  $count,
        ];


        return view('admin.adminhome',$data);
                
            }
        $hasSupervisorWiseEmployee       = $this->employee->select('employee_id')->where('supervisor_id',session('logged_session_data.employee_id'))->get()->toArray();
        if(count($hasSupervisorWiseEmployee) == 0 ){
            $leaveApplication = [];
        }else {
            $leaveApplication  = $this->leaveApplication->with(['employee','leaveType'])
            ->whereYear('application_date', date("Y"))
                ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
             
                ->where('status',1)
                ->orderBy('status','asc')
                ->orderBy('leave_application_id','desc')
                ->get();
        }

        $date            = date('Y-m-d');
        $attendanceData  = $this->safeCallStoredProcedure('SP_DailyAttendance', [$date, session('logged_session_data.company_id')]);
        $totalEmployee   = $this->employee ->where('company_id',session('logged_session_data.company_id'))->where('status',1)->count();
        $totalDepartment = $this->department ->where('company_id',session('logged_session_data.company_id'))->count();

        $employeePerformance =  $this->employeePerformance->select('employee_performance.*',DB::raw('AVG(employee_performance_details.rating) as rating'))
                                ->with(['employee'=>function($d){
                                    $d->with('department');
                                }])
                                ->join('employee_performance_details','employee_performance_details.employee_performance_id','=','employee_performance.employee_performance_id')
                                ->where('month', function($query){
                                    $query->select(DB::raw('MAX(`month`) AS month'))->from('employee_performance');
                                })->where('employee_performance.status',1)->groupBy('employee_id')->get();

        $employeeAward = $this->employeeAward->with(['employee'=>function($d){
                            $d->with('department');
                        }])->limit(10)->orderBy('employee_award_id','DESC')->get();

        $notice = $this->notice->with('createdBy')->where('company_id',session('logged_session_data.company_id'))->orderBy('notice_id','DESC')->where('status','Published')->get();

         
               // date of birth in this month 

        $firstDayThisMonth = date('Y-m-d');
        $lastDayThisMonth  = date("Y-m-d", strtotime("+1 month", strtotime($firstDayThisMonth)));

        $from_date_explode = explode('-', $firstDayThisMonth);
        $from_day = $from_date_explode[2];
        $from_month = $from_date_explode[1];
        $concatFormDayAndMonth = $from_month.'-'.$from_day;

        $to_date_explode = explode('-', $lastDayThisMonth);
        $to_day = $to_date_explode[2];
        $to_month = $to_date_explode[1];
        $concatToDayAndMonth = $to_month.'-'.$to_day;

       //  $upcoming_birtday =  Employee::orderBy('date_of_birth','desc')->whereRaw("DATE_FORMAT(date_of_birth, '%m-%d') >= '".$concatFormDayAndMonth."' AND DATE_FORMAT(date_of_birth, '%m-%d') <= '".$concatToDayAndMonth."' ")->get();
       $upcoming_birtday =  Employee::whereRaw("DATE_ADD(date_of_birth, INTERVAL YEAR(CURDATE())-YEAR(date_of_birth) + IF(DAYOFYEAR(CURDATE()) > DAYOFYEAR(date_of_birth),1,0)YEAR) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)")
       ->where('status',1)
       ->where('company_id',session('logged_session_data.company_id'))
       ->orderBy(DB::raw("MONTH(date_of_birth),DAY(date_of_birth)"))
       ->get();
       $leaveData1  = DB::table("leave_application")->select(DB::raw(" application_from_date as leavedate,DATE_FORMAT(leave_application.application_from_date , '%d/%m')as `date`,(leave_application.employee_id) as `leave` "))
       ->join('employee','employee.employee_id','=','leave_application.employee_id')
       ->where('leave_application.application_from_date', '>=', DB::raw('date(now())  and leave_application.application_to_date <=date(now()) '))
       ->where('employee.company_id',session('logged_session_data.company_id'))
       ->where('leave_application.status',2);
       $leaveData  = DB::table("leave_application")->select(DB::raw(" application_to_date as leavedate,DATE_FORMAT(leave_application.application_to_date , '%d/%m')as `date`,(leave_application.employee_id) as `leave` "))
       ->join('employee','employee.employee_id','=','leave_application.employee_id')
       ->where('leave_application.application_from_date', '>=', DB::raw('date(now())  and leave_application.application_to_date <=date(now()) '))
       ->where('employee.company_id',session('logged_session_data.company_id'))
       ->where('leave_application.status',2)
       ->union($leaveData1)
        ->get();
        $today=date("Y-m-d");
        $count=0;
        foreach ($leaveData as $lData)
{
   // echo ($lData->leavedate." ".$date);
   //echo $lData->leavedate;
  if($lData->leavedate==$today)
  {
 
       $count++;
    
  }
  
}
		$year=DATE('Y');
		$month=DATE('m');
        $holiday =("select *from holiday_details WHERE YEARWEEK(from_date)= YEARWEEK(now()) and company_id='".session('logged_session_data.company_id')."'  ")  ;
        $result = DB::select(DB::raw($holiday));
        
        $data = [
            'attendanceData'    =>$attendanceData,
            'totalEmployee'     =>$totalEmployee,
            'totalDepartment'   =>$totalDepartment,
            'totalAttendance'   =>count($attendanceData),
            'totalAbsent'       =>$totalEmployee - count($attendanceData)-$count,
            'employeePerformance'  =>$employeePerformance,
            'employeeAward'     =>$employeeAward,
            'notice'            =>  $notice,
            'leaveApplication'  =>  $leaveApplication,
            'upcoming_birtday'  =>  $upcoming_birtday,
            'holiday' 		    =>  $result,
            'totalLeave' 		    =>  $count,
        ];


        return view('admin.adminhome',$data);
    }

public function summaryReportDataFormat($employee_id){
        //$leaveType                  = LeaveType::get();
        $leaveType      = $this->commonRepository->leaveTypeLists(session('logged_session_data.company_id'));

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
                $getNumberOfEarnLeave       = $this->leaveRepository->calculateEmployeeEarnLeave($value->leave_type_id,$employee_id,session('logged_session_data.company_id'),$action);
                $Employeearn=$this->leaveRepository->Employeearn($employee_id);
                $temp['num_of_day']         = $getNumberOfEarnLeave['totalEarnLeave'];
                $temp['leave_consume']      = $getNumberOfEarnLeave['leaveConsume'];
                $temp['current_balance']    = $getNumberOfEarnLeave['currentBalance'];
                $temp['Employeearn'] =$Employeearn;
               // echo "Current:".$Employeearn;

            }
			else if($value->leave_type_id == 2){
                $action = "getCausalLeaveBalanceAndExpenseBalance";
                $getNumberOfEarnLeave       = $this->leaveRepository->calculateEmployeeCausalLeave($value->leave_type_id,$employee_id,session('logged_session_data.company_id'),$action);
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
    public function profile()
    {
        $employeeInfo       = Employee::where('employee.employee_id',session('logged_session_data.employee_id'))->first();
        $employeeExperience = EmployeeExperience::where('employee_id',session('logged_session_data.employee_id'))->get();
        $employeeEducation  = EmployeeEducationQualification::where('employee_id',session('logged_session_data.employee_id'))->get();

         return view('admin.user.user.profile',['employeeInfo'=>$employeeInfo,'employeeExperience'=>$employeeExperience,'employeeEducation'=>$employeeEducation]);
    }
    public function myteam()
    {
        $hasSupervisorWiseEmployee       = Employee::select('employee_id')->where('status','1')->where('supervisor_id',session('logged_session_data.employee_id'))->get()->toArray();
       // $employeeInfo       = Employee::>whereIn('employee_id',array_values($hasSupervisorWiseEmployee))-> ->get();
        $results = Employee::with(['userName'=>function($q){
            $q->with('role');
        },'department','designation','branch','payGrade','supervisor','hourlySalaries'])
        ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
        ->orderBy('employee_id','DESC')->get();


         return view('admin.user.user.myteam',['employeeInfo'=>$results]);
    }

    public function chart()
    {
        $present  = DB::table("employee")->select(DB::raw(" (view_employee_in_out_data.date) as newdate,DATE_FORMAT(date, '%d/%m') as date,(select count(*) from employee where employee.company_id=".session('logged_session_data.company_id'). " and employee.status=1)as total,Count((view_employee_in_out_data.finger_print_id)) as present 
       
"))
->join('view_employee_in_out_data','view_employee_in_out_data.finger_print_id','=','employee.finger_id')
->where('employee.status',"1")
->where('employee.company_id',session('logged_session_data.company_id'))
->where('date', '>=', DB::raw('now() - INTERVAL 10 day and date <=now()'))
->groupBy('view_employee_in_out_data.date')
 ->get();
$leavedata=array();
$late=array();
 foreach( $present as $absent)
 {
     $date=$absent->newdate;
     $date1=$absent->date;
    // var_dump($absent->date);
    $attendanceData  = $this->safeCallStoredProcedure('SP_DailyAttendance', [$date, session('logged_session_data.company_id')]);
 $count=0;
 $leaveData1  = DB::table("leave_application")->select(DB::raw(" application_from_date as leavedate,DATE_FORMAT(leave_application.application_from_date , '%d/%m')as `date`,(leave_application.employee_id) as `leave` "))
 ->join('employee','employee.employee_id','=','leave_application.employee_id')
 ->where('leave_application.application_from_date', '>=', DB::raw('now() - INTERVAL 10 day and leave_application.application_to_date <=now()'))
 ->where('employee.company_id',session('logged_session_data.company_id'))
 ->where('leave_application.status',2);
 $leaveData  = DB::table("leave_application")->select(DB::raw(" application_to_date as leavedate,DATE_FORMAT(leave_application.application_to_date , '%d/%m')as `date`,(leave_application.employee_id) as `leave` "))
 ->join('employee','employee.employee_id','=','leave_application.employee_id')
 ->where('leave_application.application_from_date', '>=', DB::raw('now() - INTERVAL 10 day and leave_application.application_to_date <=now()'))
 ->where('employee.company_id',session('logged_session_data.company_id'))
 ->where('leave_application.status',2)
 ->union($leaveData1)
  ->get();
 
foreach ($leaveData as $lData)
{
   // echo ($lData->leavedate." ".$date);
  
  if($lData->leavedate==$date)
  {
  
       $count++;
    
  }
  
}
  $leavedata[]=array(
    'date'=> $date1,
    'leave'=>$count
);
 }

 $end_date=date('Y-m-d');
 $start_date=date('Y-m-d', strtotime('-7 day'));
 $dates=HomeController::getDatesFromRange($start_date, $end_date);
 $count=0;
 foreach( $present as $absent)
 {
   
     $date=$absent->newdate;
    // var_dump($absent->date);
    $attendanceData  = $this->safeCallStoredProcedure('SP_DailyAttendance', [$date, session('logged_session_data.company_id')]);
    foreach( $attendanceData as $attendancedata)
    {
  if($attendancedata->ifLate=="Yes")
  {
     // var_dump($date);
    $count++;
  
  }
  else {
    
  }
  
     }
  
     $late[]=array(
        'late'=> $count,
        'date'=> $date
     );
     $count=0;
 }
 $absendata=array();
 $abs;
 $absent  = DB::table("employee")->select(DB::raw("date as absdate ,DATE_FORMAT(date, '%d/%m') as date,(select count(*) from employee where employee.company_id=".session('logged_session_data.company_id'). " and employee.status=1)as total,((select count(*) from employee where employee.company_id=".session('logged_session_data.company_id'). " and employee.status=1)-Count((view_employee_in_out_data.finger_print_id))) as absent"))
 ->join('view_employee_in_out_data','view_employee_in_out_data.finger_print_id','=','employee.finger_id')
 ->where('employee.status',"1")
 ->where('employee.company_id',session('logged_session_data.company_id'))
 ->where('date', '>=', DB::raw('now() - INTERVAL 10 day and date <=now()'))
 ->groupBy('view_employee_in_out_data.date')
  ->get();
foreach( $absent as $absdata)
{
    $absdate= $absdata->date;
    $abs=$absdata->absent;
    foreach( $leavedata as $leaved)
{
 //  var_dump($leaved);
    if($leaved['leave']!=0 && $leaved['date']== $absdate)
    {
        $abs=$absdata->absent-$leaved['leave'];

    }
    
}

$absendata[]=array(
    'absent'=> $abs,
    'date'=> $absdata->date
 );
}
$missdata=array();
foreach( $present as $mispunch)
{
$misspunch  = DB::table("employee_misspunch")->select(DB::raw(" ( employee_misspunch.miss_punch_date) as newdate,DATE_FORMAT(miss_punch_date, '%d/%m') as date,count(*) as misspunch"))
->join('employee','employee_misspunch.employee_id','=','employee.employee_id')
->where('employee.status',"1")
->where('employee.company_id',session('logged_session_data.company_id'))
->where('miss_punch_date', '>=', DB::raw('now() - INTERVAL 10 day and miss_punch_date <=now()'))
->groupBy('miss_punch_date')
->get();
$misscount=0;
$newdate=$mispunch->newdate;
foreach($misspunch as $miss)
{
    
    if($miss->newdate==$mispunch->newdate)
    {
    $newdate=$miss->newdate;
    $misscount=$miss->misspunch;
    }
}
// if($leaved['leave']!=0 && $leaved['date']== $absdate)
// {
//     $abs=$absdata->absent-$leaved['leave'];

// }
$missdata[]=array(
    'newdate'=> $newdate,
    'date'=> $mispunch->date,
    'misspunch'=> $misscount
 );
}

 $data = [
    'present'    =>$present,
    'leaveData'=>   $leavedata,
    'absent'=>   $absendata,
    'late'=> $late,
    'misspunch'=> $missdata
    //'attendanceData'=>count$attendanceData
 ];
 return   response()->json([
    'data' => $data
]);
    }
public function absentdata()
{
    $misspunch  = DB::select("select employee.employee_id,employee.photo,CONCAT(COALESCE(employee.first_name,''),' ',COALESCE(employee.last_name,'')) AS fullName,department.department_name from employee  left join employee_attendance on employee.finger_id=employee_attendance.finger_print_id and date(employee_attendance.in_out_time)=CURDATE()  join department on employee.department_id=department.department_id where  date(employee_attendance.in_out_time)IS NULL and employee.status=1 and employee.company_id=1 GROUP by employee.finger_id
    ");
  return   response()->json([
        'data' => $misspunch
    ]);
}
public function presentdata()
{
    $date=date("Y-m-d");
    $attendanceData  = $this->safeCallStoredProcedure('SP_DailyAttendance', [$date, session('logged_session_data.company_id')]);
    return   response()->json([
        'data' => $attendanceData
    ]);
}
    public function getDatesFromRange($start, $end, $format = 'Y-m-d') { 
      
        // Declare an empty array 
        $array = array(); 
          
        // Variable that store the date interval 
        // of period 1 day 
        $interval = new DateInterval('P1D'); 
      
        $realEnd = new DateTime($end); 
        $realEnd->add($interval); 
      
        $period = new DatePeriod(new DateTime($start), $interval, $realEnd); 
      
        // Use loop to store date into array 
    
        foreach($period as $date) {                  
            $array[] = $date->format($format);  
        } 
      
        // Return the array elements 
        return $array; 
    }
    public function mail()
    {

        $user = array(
            'name' => "Learning Laravel",
        );

        Mail::send('emails.mailExample', $user, function($message){
            $message->to("kamrultouhidsak@gmail.com");
            $message->subject('E-Mail Example');
        });

        return "Your email has been sent successfully";
    }
}
