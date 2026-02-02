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


use Mail;


class HomeController extends Controller
{

    protected $employeePerformance,$leaveApplication,$notice,$employeeExperience,$department,$employee,$employeeAward,$attendanceRepository,$warning,$termination,$leaveRepository;

    function __construct(
                        EmployeePerformance $employeePerformance,
                        LeaveApplication $leaveApplication,
                        Notice $notice,EmployeeExperience
                        $employeeExperience,Department
                        $department,Employee $employee,EmployeeAward
                        $employeeAward,AttendanceRepository $attendanceRepository,
                        Warning $warning,Termination $termination,LeaveRepository $leaveRepository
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
    }


    public function index()
    {


        if(session('logged_session_data.role_id') != 1){
			$employeeget = Employee::where('employee_id',session('logged_session_data.employee_id'))->get();
				$shift_id;
			foreach($employeeget as $empinfo)
			{
				$shift_id=$empinfo->work_shift_id;
			}
            $attendanceData = $this->attendanceRepository->getEmployeeMonthlyAttendance( date("Y-m-01"),date("Y-m-d"),session('logged_session_data.employee_id'),$shift_id);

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

            $notice = $this->notice->with('createdBy')->orderBy('notice_id','DESC')->where('status','Published')->get();

            $terminationData = $this->termination->with('terminateBy')->where('terminate_to',session('logged_session_data.employee_id'))->first();

            $hasSupervisorWiseEmployee       = $this->employee->select('employee_id')->where('supervisor_id',session('logged_session_data.employee_id'))->get()->toArray();
            if(count($hasSupervisorWiseEmployee) == 0 ){
                $leaveApplication = [];
            }else {
                $leaveApplication  = $this->leaveApplication->with(['employee','leaveType'])
                    ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
                    ->where('status',1)
                    ->orderBy('status','asc')
                    ->orderBy('leave_application_id','desc')
                    ->get();
            }

            $employeeInfo = $this->employee->with('designation')->where('employee_id',session('logged_session_data.employee_id'))->first();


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
         $upcoming_birtday =  Employee::orderBy('date_of_birth','desc')->whereRaw(" DATE_ADD(date_of_birth, 
                INTERVAL YEAR(CURDATE())-YEAR(date_of_birth)
                         + IF(DAYOFYEAR(CURDATE()) > DAYOFYEAR(date_of_birth),1,0)
                YEAR)  
            BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)")
			->where('status',1)
			->get();
		$year=DATE('Y');
		$date=DATE('Y-m-d');
		$month=DATE('m');
		
    //Get the first day of the month.
   

		 //$holiday =("SELECT from_date,comment from holiday_details  where YEAR(from_date)='$year' and MONTH(from_date)='$month' ")  ;
		 $holiday =("select *from holiday_details WHERE YEARWEEK(from_date)= YEARWEEK(now())  ")  ;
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

            else if(session('logged_session_data.role_id') == 15) {
                
        $hasSupervisorWiseEmployee       = $this->employee->select('employee_id')->where('supervisor_id',session('logged_session_data.employee_id'))->get()->toArray();
        if(count($hasSupervisorWiseEmployee) == 0 ){
            $leaveApplication = [];
        }else {
            $leaveApplication  = $this->leaveApplication->with(['employee','leaveType'])
                ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
                ->where('status',1)
                ->orderBy('status','asc')
                ->orderBy('leave_application_id','desc')
                ->get();
        }

        $date            = date('Y-m-d');
        $attendanceData  = DB::select("call `SP_DailyAttendance`('".$date."')");
        $totalEmployee   = $this->employee->where('status',1)->count();
        $totalDepartment = $this->department->count();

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

        $notice = $this->notice->with('createdBy')->orderBy('notice_id','DESC')->where('status','Published')->get();

         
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
         $upcoming_birtday =  Employee::orderBy('date_of_birth','desc')->whereRaw(" DATE_ADD(date_of_birth, 
                INTERVAL YEAR(CURDATE())-YEAR(date_of_birth)
                         + IF(DAYOFYEAR(CURDATE()) > DAYOFYEAR(date_of_birth),1,0)
                YEAR)  
            BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)")->get();
		$year=DATE('Y');
		$month=DATE('m');
		 $holiday =("SELECT from_date,comment from holiday_details  WHERE YEARWEEK(from_date)= YEARWEEK(now())")  ;
		 $result = DB::select(DB::raw($holiday));
        
        $data = [
            'attendanceData'    =>$attendanceData,
            'totalEmployee'     =>$totalEmployee,
            'totalDepartment'   =>$totalDepartment,
            'totalAttendance'   =>count($attendanceData),
            'totalAbsent'       =>$totalEmployee - count($attendanceData),
            'employeePerformance'  =>$employeePerformance,
            'employeeAward'     =>$employeeAward,
            'notice'            =>  $notice,
            'leaveApplication'  =>  $leaveApplication,
            'upcoming_birtday'  =>  $upcoming_birtday,
            'holiday' 		    =>  $result,
        ];


        return view('admin.adminhome',$data);
                
            }
        $hasSupervisorWiseEmployee       = $this->employee->select('employee_id')->where('supervisor_id',session('logged_session_data.employee_id'))->get()->toArray();
        if(count($hasSupervisorWiseEmployee) == 0 ){
            $leaveApplication = [];
        }else {
            $leaveApplication  = $this->leaveApplication->with(['employee','leaveType'])
                ->whereIn('employee_id',array_values($hasSupervisorWiseEmployee))
                ->where('status',1)
                ->orderBy('status','asc')
                ->orderBy('leave_application_id','desc')
                ->get();
        }

        $date            = date('Y-m-d');
        $attendanceData  = DB::select("call `SP_DailyAttendance`('".$date."')");
        $totalEmployee   = $this->employee->where('status',1)->count();
        $totalDepartment = $this->department->count();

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

        $notice = $this->notice->with('createdBy')->orderBy('notice_id','DESC')->where('status','Published')->get();

         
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
         $upcoming_birtday =  Employee::orderBy('date_of_birth','desc')->whereRaw(" DATE_ADD(date_of_birth, 
                INTERVAL YEAR(CURDATE())-YEAR(date_of_birth)
                         + IF(DAYOFYEAR(CURDATE()) > DAYOFYEAR(date_of_birth),1,0)
                YEAR)  
            BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)")->get();
		$year=DATE('Y');
		$month=DATE('m');
		 $holiday =("SELECT from_date,comment from holiday_details  WHERE YEARWEEK(from_date)= YEARWEEK(now())")  ;
		 $result = DB::select(DB::raw($holiday));
        
        $data = [
            'attendanceData'    =>$attendanceData,
            'totalEmployee'     =>$totalEmployee,
            'totalDepartment'   =>$totalDepartment,
            'totalAttendance'   =>count($attendanceData),
            'totalAbsent'       =>$totalEmployee - count($attendanceData),
            'employeePerformance'  =>$employeePerformance,
            'employeeAward'     =>$employeeAward,
            'notice'            =>  $notice,
            'leaveApplication'  =>  $leaveApplication,
            'upcoming_birtday'  =>  $upcoming_birtday,
            'holiday' 		    =>  $result,
        ];


        return view('admin.adminhome',$data);
    }

public function summaryReportDataFormat($employee_id){
        $leaveType                  = LeaveType::get();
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
                $getNumberOfEarnLeave       = $this->leaveRepository->calculateEmployeeEarnLeave($value->leave_type_id,$employee_id,$action);
                $temp['num_of_day']         = $getNumberOfEarnLeave['totalEarnLeave'];
                $temp['leave_consume']      = $getNumberOfEarnLeave['leaveConsume'];
                $temp['current_balance']    = $getNumberOfEarnLeave['currentBalance'];

            }
			else if($value->leave_type_id == 2){
                $action = "getCausalLeaveBalanceAndExpenseBalance";
                $getNumberOfEarnLeave       = $this->leaveRepository->calculateEmployeeCausalLeave($value->leave_type_id,$employee_id,$action);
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
