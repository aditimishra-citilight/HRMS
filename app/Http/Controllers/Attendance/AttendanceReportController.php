<?php

namespace App\Http\Controllers\Attendance;

use App\Repositories\AttendanceRepository;
use App\Repositories\AttendanceRepository2;
use App\Http\Controllers\Controller;

use App\Lib\Enumerations\UserStatus;

use Illuminate\Support\Facades\DB;

use Barryvdh\DomPDF\Facade as PDF;

use App\Model\PrintHeadSetting;
use App\Model\CompanyMaster;

use Illuminate\Http\Request;

use App\Model\LeaveType;

use App\Model\Employee;
use App\Repositories\CommonRepository;
use DateTime;


class AttendanceReportController extends Controller
{

    protected $attendanceRepository;
    protected $commonRepository;
    protected $attendanceRepository2;
    public function __construct(AttendanceRepository $attendanceRepository,CommonRepository $commonRepository,AttendanceRepository2 $attendanceRepository2){
        $this->attendanceRepository = $attendanceRepository;
        $this->commonRepository = $commonRepository;
        $this->attendanceRepository2=$attendanceRepository2;
        
    }



    public function dailyAttendance(Request $request){
        $results = [];
        if($_POST){
          $results = $this->attendanceRepository->getEmployeeDailyAttendance($request->date,session('logged_session_data.company_id'));  
        }
        
        return view('admin.attendance.report.dailyAttendance',['results' => $results,'formData'=> $request->date]);
    }




    public function monthlyAttendance(Request $request){
		$employeeget = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',$request->employee_id)->get();
        $employeeList = Employee::where('status',UserStatus::$ACTIVE)
        ->where('company_id',session('logged_session_data.company_id'))
        ->get();
		$shift_id;
		foreach($employeeget as $empinfo)
		{
			$shift_id=$empinfo->work_shift_id;
		}
        $results = [];
        if($_POST) {
            $results = $this->attendanceRepository->getEmployeeMonthlyAttendance(dateConvertFormtoDB($request->from_date), dateConvertFormtoDB($request->to_date),$request->employee_id,$shift_id,session('logged_session_data.company_id'));
        }
        return view('admin.attendance.report.monthlyAttendance',['results' => $results,'employeeList' => $employeeList,'from_date'=>$request->from_date,'to_date'=>$request->to_date,'employee_id'=>$request->employee_id]);
    }



    public function myAttendanceReport(Request $request){
        $employeeList = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',session('logged_session_data.employee_id'))->get();
		$employeeget = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',$request->employee_id)->get();
		$shift_id=0;
		foreach($employeeget as $empinfo)
		{
			$shift_id=$empinfo->work_shift_id;
		}
        $results=[];
        if($_POST) {
            $results = $this->attendanceRepository->getEmployeeMonthlyAttendance(dateConvertFormtoDB($request->from_date), dateConvertFormtoDB($request->to_date),session('logged_session_data.employee_id'),$shift_id,session('logged_session_data.company_id'));
        }else{
            $results = $this->attendanceRepository->getEmployeeMonthlyAttendance(date('Y-m-01'),date("Y-m-t", strtotime(date('Y-m-01'))),session('logged_session_data.employee_id'),$shift_id,session('logged_session_data.company_id'));
        }

        return view('admin.attendance.report.mySummaryReport',['results' => $results,'employeeList' => $employeeList,'from_date'=>$request->from_date,'to_date'=>$request->to_date,'employee_id'=>$request->employee_id]);
    }



    public function downloadDailyAttendance($date){
        $printHead = PrintHeadSetting::first();
      
        $results = $this->attendanceRepository->getEmployeeDailyAttendance($date);  
      

        $data = [
            'results'   => $results,
            'date'      => $date,
            'printHead' => $printHead,
        ];
        $pdf = PDF::loadView('admin.attendance.report.pdf.dailyAttendancePdf',$data);
        $pdf->setPaper('A4', 'landscape');
        $pageName = $date."-attendance.pdf";
        return $pdf->download($pageName);
    }



    public function downloadMonthlyAttendance(Request $request){

        $employeeInfo    = Employee::with('department')->where('employee_id',$request->employee_id)->first();
        $printHead       = PrintHeadSetting::first();
        $results         = $this->attendanceRepository->getEmployeeMonthlyAttendance(dateConvertFormtoDB($request->from_date), dateConvertFormtoDB($request->to_date),$request->employee_id);

        $data = [
            'results'        => $results,
            'form_date'      => dateConvertFormtoDB($request->from_date),
            'to_date'        => dateConvertFormtoDB($request->to_date),
            'printHead'      => $printHead,
            'employee_name'  => $employeeInfo->first_name.' '.$employeeInfo->last_name,
            'department_name'=> $employeeInfo->department->department_name,
        ];

        $pdf = PDF::loadView('admin.attendance.report.pdf.monthlyAttendancePdf',$data);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download("monthly-attendance.pdf");
    }



    public function downloadMyAttendance(Request $request){
        $employeeInfo   = Employee::with('department')->where('employee_id',$request->employee_id)->first();
        $printHead      = PrintHeadSetting::first();
        $results        = $this->attendanceRepository->getEmployeeMonthlyAttendance(dateConvertFormtoDB($request->from_date), dateConvertFormtoDB($request->to_date),$request->employee_id);
        $data = [
            'results'       => $results,
            'form_date'     => dateConvertFormtoDB($request->from_date),
            'to_date'       => dateConvertFormtoDB($request->to_date),
            'printHead'     => $printHead,
            'employee_name' => $employeeInfo->first_name.' '.$employeeInfo->last_name,
            'department_name' => $employeeInfo->department->department_name,
        ];

        $pdf = PDF::loadView('admin.attendance.report.pdf.mySummaryReportPdf',$data);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download("my-attendance.pdf");
    }



    public function attendanceSummaryReport(Request $request){
		$employeeget = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',$request->employee_id)
        ->where('company_id',session('logged_session_data.company_id'))
        ->get();
		foreach($employeeget as $empinfo)
		{
			$shift_id=$empinfo->work_shift_id;
		}
        if($request->month){
            $month = $request->month;
        }else{
            $month = date("Y-m");
        }

        $monthAndYear    = explode('-',$month);
        $month_data          = $monthAndYear[1];
        $dateObj        = DateTime::createFromFormat('!m', $month_data);
        $monthName      = $dateObj->format('F');

        $monthToDate   = findMonthToAllDate($month);
        //$leaveType     = LeaveType::get();
        $leaveType      = $this->commonRepository->leaveTypeLists(session('logged_session_data.company_id'));
        $result        = $this->attendanceRepository->findAttendanceSummaryReport($month,session('logged_session_data.company_id'));
		//var_dump($result); 

        return view('admin.attendance.report.summaryReport',['results' => $result,'monthToDate' => $monthToDate,'month' => $month,'leaveTypes' => $leaveType,'monthName' => $monthName]);
    }

    public function attendancetotalSummaryReport(Request $request){
		$employeeget = Employee::where('status',UserStatus::$ACTIVE)->where('employee_id',$request->employee_id)
        ->where('company_id',session('logged_session_data.company_id'))
        ->get();
		foreach($employeeget as $empinfo)
		{
			$shift_id=$empinfo->work_shift_id;
		}
        if($request->month){
            $month = $request->month;
        }else{
            $month = date("Y-m");
        }

        $monthAndYear    = explode('-',$month);
        $month_data          = $monthAndYear[1];
        $dateObj        = DateTime::createFromFormat('!m', $month_data);
        $monthName      = $dateObj->format('F');

        $monthToDate   = findMonthToAllDate($month);
        //$leaveType     = LeaveType::get();
        $leaveType      = $this->commonRepository->leaveTypeLists(session('logged_session_data.company_id'));
      $result        = $this->attendanceRepository2->findAttendancetotalSummaryReport($month,session('logged_session_data.company_id'));
      // Optional: add ?debug=1 to URL to see raw backend values for verification (remove in production)
      $debugSample = null;
      if ($request->has('debug') && count($result) > 0) {
          reset($result);
          $firstKey = key($result);
          $firstRows = $result[$firstKey];
          $workindays = isset($firstRows[0]['workindays']) ? $firstRows[0]['workindays'] : null;
          $monthdays = isset($firstRows[0]['monthdays']) ? $firstRows[0]['monthdays'] : null;
          $present = 0; $absence = 0; $leave = 0;
          foreach ($firstRows as $r) {
              if (isset($r['attendance_status'])) {
                  if ($r['attendance_status'] == 'present') $present++;
                  elseif ($r['attendance_status'] == 'absence') $absence++;
                  elseif ($r['attendance_status'] == 'leave') $leave++;
              }
          }
          $debugSample = ['employee' => $firstKey, 'workindays' => $workindays, 'monthdays' => $monthdays, 'present' => $present, 'absence' => $absence, 'leave' => $leave, 'total_rows' => count($firstRows)];
      }
      return view('admin.attendance.report.TotalsummaryReport',['results' => $result,'monthToDate' => $monthToDate,'month' => $month,'leaveTypes' => $leaveType,'monthName' => $monthName,'debugSample' => $debugSample]);
    }

	  public function PayregisterReport(Request $request){
        if($request->month){
            $month = $request->month;
        }else{
            $month = date("Y-m");
        }

        $monthAndYear    = explode('-',$month);
        $month_data          = $monthAndYear[1];
        $dateObj        = DateTime::createFromFormat('!m', $month_data);
        $monthName      = $dateObj->format('F');

        $monthToDate   = findMonthToAllDate($month);
      //  $leaveType     = LeaveType::get();
        $leaveType      = $this->commonRepository->leaveTypeLists(session('logged_session_data.company_id'));

        $result        = $this->attendanceRepository->findAttendanceSummarypayReport($month,session('logged_session_data.company_id'));
		//$empid= $result['employee_id'];
       // $result        = $this->attendanceRepository->Employeepayroll($month);
		//var_dump($result);  
        return view('admin.attendance.report.pay_register',['results' => $result,'monthToDate' => $monthToDate,'month' => $month,'leaveTypes' => $leaveType,'monthName' => $monthName]);
    }
	
	  public function PayregisterempReport(Request $request){
        if($request->month){
            $month = $request->month;
        }else{
            $month = date("Y-m");
        }

        $monthAndYear    = explode('-',$month);
        $month_data          = $monthAndYear[1];
        $dateObj        = DateTime::createFromFormat('!m', $month_data);
        $monthName      = $dateObj->format('F');

        $monthToDate   = findMonthToAllDate($month);
       // $leaveType     = LeaveType::get();
        $leaveType      = $this->commonRepository->leaveTypeLists(session('logged_session_data.company_id'));

        $result        = $this->attendanceRepository->findAttendanceSummaryReportemployee($month,session('logged_session_data.employee_id'));
		//$empid= $result['employee_id'];
       // $result        = $this->attendanceRepository->Employeepayroll($month);
		//var_dump($result);  
        return view('admin.attendance.report.payslip_month',['results' => $result,'monthToDate' => $monthToDate,'month' => $month,'leaveTypes' => $leaveType,'monthName' => $monthName]);
    }
	
	 public function Payregisterformat($month,$employee_id){
	 //$employeeInfo   = Employee::with('department')->where('employee_id',$request->employee_id)->first();

        
            $month = $month;
			$employee_id=$employee_id;
		

        $monthAndYear    = explode('-',$month);
        $month_data          = $monthAndYear[1];
        $dateObj        = DateTime::createFromFormat('!m', $month_data);
        $monthName      = $dateObj->format('F');

        $monthToDate   = findMonthToAllDate($month);
        //$leaveType     = LeaveType::get();
        $leaveType      = $this->commonRepository->leaveTypeLists(session('logged_session_data.company_id'));

        $result        = $this->attendanceRepository->findAttendanceSummaryReportemployee($month,$employee_id,session('logged_session_data.company_id'));
		//$empid= $result['employee_id'];
        $printHead      = CompanyMaster::where('company_id',session('logged_session_data.company_id'))->first();
       // $result        = $this->attendanceRepository->Employeepayroll($month);
		//var_dump($printHead );  
      return view('admin.attendance.report.salaryslip',['results' => $result,'monthToDate' => $monthToDate,'month' => $month,'leaveTypes' => $leaveType,'monthName' => $monthName,'printHead'=> $printHead ]);
    }
    public function downloadAttendanceSummaryReport($month){
        $printHead      = CompanyMaster::first();
        $monthToDate   = findMonthToAllDate($month);
        $leaveType     = LeaveType::get();
        $result        = $this->attendanceRepository->findAttendanceSummaryReport($month,session('logged_session_data.company_id'));

        $monthAndYear    = explode('-',$month);
        $month_data          = $monthAndYear[1];
        $dateObj        = DateTime::createFromFormat('!m', $month_data);
        $monthName      = $dateObj->format('F');

        $data = [
            'results'   => $result,
            'month'     => $month,
            'printHead' => $printHead,
            'monthToDate' => $monthToDate,
            'leaveTypes' => $leaveType,
            'monthName' => $monthName,
        ];
        $pdf = PDF::loadView('admin.attendance.report.pdf.attendanceSummaryReportPdf',$data);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download("attendance-summaryReport.pdf");
    }


}
