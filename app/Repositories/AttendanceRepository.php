<?php
namespace App\Repositories;

use App\Lib\Enumerations\LeaveStatus;

use App\Lib\Enumerations\UserStatus;

use Illuminate\Support\Facades\DB;

use App\Model\LeaveApplication;

use App\Model\Employee;

use App\Model\SalaryDetailSave;
use App\Model\Employee_Weekoff;
use App\Traits\SafeStoredProcedureTrait;
use DateTime;


class AttendanceRepository
{
    use SafeStoredProcedureTrait;

    // public function getEmployeeDailyAttendance($date=false){
       // if($date){
           // $data = dateConvertFormtoDB($date);
       // }else {
           // $data = date("Y-m-d");
       // }
       // $queryResults =  DB::select("call `SP_DailyAttendance`('".$data."')");
       // $results = [];
       // foreach ($queryResults as $value){
          // $results[$value->department_name][] = $value;
       // }
        // return $results;
    // }

    public function getEmployeeDailyAttendance($date=false,$companyid){
       if($date){
           $data = dateConvertFormtoDB($date);
       }else {
           $data = date("Y-m-d");
       }
       $queryResults =  $this->safeCallStoredProcedure('Sp_Daily_Attendance_Report', [$data, $companyid]);
       $results = [];
       foreach ($queryResults as $value){
          $results[$value->department_name][] = $value;
       }
        return $results;
    }
    public function getEmployeeDailyAttendanceemp($date=false,$companyid){
        if($date){
            $data = dateConvertFormtoDB($date);
        }else {
            $data = date("Y-m-d");
        }
        $queryResults =  $this->safeCallStoredProcedure('Sp_Daily_Attendance_Report', [$data, $companyid]);
        $results = [];
        foreach ($queryResults as $value){
           $results[$value->department_name][] = $value;
        }
         return $results;
     }

    public function getEmployeeMonthlyAttendance($from_date, $to_date,$employee_id,$shift,$companyid){
        $dataFormat = [];
        $workingDates = [];
        $monthlyAttendanceData = [];
        $employeeLeaveRecords = [];

        try {
            $monthlyAttendanceData = $this->safeCallStoredProcedure('SP_monthlyAttendance', [$employee_id, $from_date, $to_date]);
        } catch (\Throwable $e) {
            // safeCallStoredProcedure already handles most SP errors, but keep this extra guard
            \Log::warning('getEmployeeMonthlyAttendance: SP_monthlyAttendance failed', ['error' => $e->getMessage()]);
            $monthlyAttendanceData = [];
        }

        if (empty($monthlyAttendanceData)) {
            // Prefer reading from employee_attendance directly (most reliable on local)
            $monthlyAttendanceData = $this->getEmployeeMonthlyAttendanceFromTable($employee_id, $from_date, $to_date);
        }

        if (empty($monthlyAttendanceData)) {
            // Final fallback: relies on view_employee_in_out_data
            $monthlyAttendanceData = $this->getEmployeeMonthlyAttendanceFallback($employee_id, $from_date, $to_date);
        }

        try {
            $workingDates = $this->number_of_working_days_date($from_date, $to_date, 2, $employee_id, $companyid);
        } catch (\Throwable $e) {
            \Log::warning('getEmployeeMonthlyAttendance: number_of_working_days_date failed', ['error' => $e->getMessage()]);
            $workingDates = [];
        }
        if (empty($workingDates)) {
            $workingDates = $this->buildWorkingDatesFallback($from_date, $to_date);
        }
        try {
            $employeeLeaveRecords = $this->getEmployeeLeaveRecord($from_date, $to_date, $employee_id);
        } catch (\Throwable $e) {
            $employeeLeaveRecords = [];
        }

        $start_date = date('m', strtotime($from_date)) . '-01';
        $end_date   = date("Y-m-t", strtotime($start_date));
        $govtHolidays = $this->safeCallStoredProcedureRaw('call SP_getHoliday("'. $start_date .'","'.$end_date .'","'.$companyid.'")');

        $emptyAttendanceEmployee = null;
        if (!empty($workingDates)) {
            $emp = Employee::where('employee_id', $employee_id)->first();
            if ($emp) {
                $deptName = '';
                if (!empty($emp->department_id)) {
                    $d = \App\Model\Department::find($emp->department_id);
                    $deptName = $d ? $d->department_name : '';
                }
                $emptyAttendanceEmployee = (object)[
                    'employee_id'     => $emp->employee_id,
                    'fullName'        => trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')),
                    'department_name' => $deptName,
                    'finger_print_id' => $emp->finger_id ?? '',
                ];
            }
            if (!$emptyAttendanceEmployee) {
                $emptyAttendanceEmployee = (object)[
                    'employee_id' => $employee_id,
                    'fullName' => '',
                    'department_name' => '',
                    'finger_print_id' => '',
                ];
            }
        }

        if (!empty($workingDates)) {
            foreach ($workingDates as $data) {
                $flag = 0;
                $value = null;
                $dataNorm = is_string($data) ? $data : date('Y-m-d', strtotime($data));
                foreach ($monthlyAttendanceData as $attRow) {
                    $attDate = is_object($attRow) && isset($attRow->date) ? $attRow->date : (is_array($attRow) ? ($attRow['date'] ?? '') : '');
                    $attDateNorm = $attDate ? date('Y-m-d', strtotime($attDate)) : '';
                    if ($attDateNorm && $dataNorm == $attDateNorm) {
                        $flag = 1;
                        $value = $attRow;
                        break;
                    }
                }
                $ifHolidayname = $this->weekly();
                try {
                    $this->getEmployeeWeekoffRecord($from_date, $to_date, $employee_id);
                } catch (\Throwable $e) {
                    // ignore
                }
                $rowEmployee = $value ? (is_object($value) ? $value : (object)$value) : $emptyAttendanceEmployee;
                if ($flag == 0) {
                    $tempArray = [
                        'employee_id'       => $rowEmployee->employee_id ?? $employee_id,
                        'fullName'          => $rowEmployee->fullName ?? '',
                        'department_name'   => $rowEmployee->department_name ?? '',
                        'finger_print_id'   => $rowEmployee->finger_print_id ?? '',
                        'date'              => $data,
                        'working_time'      => '',
                        'in_time'           => '',
                        'out_time'          => '',
                        'dayname'           => '',
                        'shift_id'          => '',
                        'lateCountTime'     => '',
                        'ifLate'            => '',
                        'totalLateTime'     => '',
                        'workingHour'       => '',
                        'action'            => in_array($data, $employeeLeaveRecords) ? 'Leave' : 'Absent',
                    ];
                    $dataFormat[] = $tempArray;
                } else {
                    $v = is_object($value) ? $value : (object)$value;
                    $tempArray = [
                        'employee_id'     => $v->employee_id ?? $employee_id,
                        'fullName'        => $v->fullName ?? '',
                        'department_name' => $v->department_name ?? '',
                        'finger_print_id' => $v->finger_print_id ?? '',
                        'date'            => $v->date ?? $data,
                        'working_time'    => $v->working_time ?? '',
                        'in_time'         => $v->in_time ?? '',
                        'out_time'        => $v->out_time ?? '',
                        'dayname'         => $ifHolidayname,
                        'lateCountTime'   => $v->lateCountTime ?? '',
                        'ifLate'          => $v->ifLate ?? '',
                        'totalLateTime'   => $v->totalLateTime ?? '',
                        'workingHour'     => $v->workingHour ?? '',
                        'action'          => '',
                    ];
                    $dataFormat[] = $tempArray;
                }
            }
        }

        return $dataFormat;
    }

    /** Fallback when SP_monthlyAttendance is missing. Replicates SP using view_employee_in_out_data. */
    protected function getEmployeeMonthlyAttendanceFallback($employeeId, $from_date, $to_date)
    {
        try {
            $sql = "SELECT employee.employee_id,
                CONCAT(COALESCE(employee.first_name,''),' ',COALESCE(employee.last_name,'')) AS fullName,
                department.department_name,
                view_employee_in_out_data.finger_print_id,
                view_employee_in_out_data.date,
                view_employee_in_out_data.working_time,
                DATE_FORMAT(view_employee_in_out_data.in_time,'%h:%i %p') AS in_time,
                DATE_FORMAT(view_employee_in_out_data.out_time,'%h:%i %p') AS out_time,
                TIME_FORMAT(work_shift.late_count_time, '%H:%i:%s') AS lateCountTime,
                (SELECT CASE WHEN DATE_FORMAT(MIN(v2.in_time),'%H:%i:00') > TIME_FORMAT(work_shift.late_count_time,'%H:%i:%s') THEN 'Yes' ELSE 'No' END
                 FROM view_employee_in_out_data v2
                 WHERE v2.finger_print_id = employee.finger_id AND v2.date = view_employee_in_out_data.date) AS ifLate,
                (SELECT CASE WHEN TIMEDIFF(DATE_FORMAT(MIN(v3.in_time),'%H:%i:%s'), work_shift.late_count_time) > '0'
                 THEN TIMEDIFF(DATE_FORMAT(MIN(v3.in_time),'%H:%i:%s'), work_shift.late_count_time) ELSE '00:00:00' END
                 FROM view_employee_in_out_data v3
                 WHERE v3.finger_print_id = employee.finger_id AND v3.date = view_employee_in_out_data.date) AS totalLateTime,
                TIMEDIFF(DATE_FORMAT(work_shift.end_time,'%H:%i:%s'), work_shift.start_time) AS workingHour
                FROM employee
                INNER JOIN view_employee_in_out_data ON view_employee_in_out_data.finger_print_id = employee.finger_id
                INNER JOIN department ON department.department_id = employee.department_id
                JOIN work_shift ON work_shift.work_shift_id = employee.work_shift_id
                WHERE employee.status = 1
                AND view_employee_in_out_data.date BETWEEN ? AND ?
                AND employee.employee_id = ?
                GROUP BY view_employee_in_out_data.date, view_employee_in_out_data.finger_print_id";
            return DB::select($sql, [$from_date, $to_date, $employeeId]);
        } catch (\Exception $e) {
            \Log::warning('getEmployeeMonthlyAttendanceFallback failed', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Query employee_attendance table directly (no view/SP).
     * Table: employee_attendance (finger_print_id, in_out_time). Joins employee (finger_id), department, work_shift.
     */
    protected function getEmployeeMonthlyAttendanceFromTable($employeeId, $from_date, $to_date)
    {
        try {
            // Fetch finger_id for the logged-in employee and query employee_attendance by finger_print_id.
            // This avoids issues with extra filters (status/company) causing local to show everything Absent.
            $emp = Employee::where('employee_id', $employeeId)->first();
            if (!$emp || empty($emp->finger_id)) {
                \Log::warning('getEmployeeMonthlyAttendanceFromTable: missing employee or finger_id', ['employee_id' => $employeeId]);
                return [];
            }

            $fingerId = $emp->finger_id;

            $sql = "SELECT
                ? AS employee_id,
                ? AS fullName,
                (SELECT department_name FROM department WHERE department_id = ?) AS department_name,
                ea.finger_print_id,
                DATE_FORMAT(ea.in_out_time,'%Y-%m-%d') AS date,
                TIMEDIFF(MAX(ea.in_out_time), MIN(ea.in_out_time)) AS working_time,
                DATE_FORMAT(MIN(ea.in_out_time),'%h:%i %p') AS in_time,
                (CASE WHEN COUNT(ea.in_out_time) > 1 THEN DATE_FORMAT(MAX(ea.in_out_time),'%h:%i %p') ELSE '' END) AS out_time,
                TIME_FORMAT((SELECT late_count_time FROM work_shift WHERE work_shift_id = ?), '%H:%i:%s') AS lateCountTime,
                (CASE
                    WHEN (SELECT late_count_time FROM work_shift WHERE work_shift_id = ?) IS NULL THEN 'No'
                    WHEN DATE_FORMAT(MIN(ea.in_out_time),'%H:%i:00') > TIME_FORMAT((SELECT late_count_time FROM work_shift WHERE work_shift_id = ?),'%H:%i:%s') THEN 'Yes'
                    ELSE 'No'
                END) AS ifLate,
                (CASE
                    WHEN (SELECT late_count_time FROM work_shift WHERE work_shift_id = ?) IS NULL THEN '00:00:00'
                    WHEN TIMEDIFF(DATE_FORMAT(MIN(ea.in_out_time),'%H:%i:%s'), (SELECT late_count_time FROM work_shift WHERE work_shift_id = ?)) > '0'
                    THEN TIMEDIFF(DATE_FORMAT(MIN(ea.in_out_time),'%H:%i:%s'), (SELECT late_count_time FROM work_shift WHERE work_shift_id = ?))
                    ELSE '00:00:00'
                END) AS totalLateTime,
                (SELECT TIMEDIFF(DATE_FORMAT(end_time,'%H:%i:%s'), DATE_FORMAT(start_time,'%H:%i:%s')) FROM work_shift WHERE work_shift_id = ?) AS workingHour
            FROM employee_attendance ea
            WHERE ea.finger_print_id = ?
              AND DATE(ea.in_out_time) BETWEEN ? AND ?
            GROUP BY DATE_FORMAT(ea.in_out_time,'%Y-%m-%d'), ea.finger_print_id";

            $fullName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
            $deptId = $emp->department_id ?? null;
            $shiftId = $emp->work_shift_id ?? null;

            $params = [
                $emp->employee_id,
                $fullName,
                $deptId,
                $shiftId,
                $shiftId,
                $shiftId,
                $shiftId,
                $shiftId,
                $shiftId,
                $shiftId,
                $fingerId,
                $from_date,
                $to_date,
            ];

            $rows = DB::select($sql, $params);
            \Log::info('getEmployeeMonthlyAttendanceFromTable: rows', [
                'employee_id' => $employeeId,
                'finger_id' => $fingerId,
                'from' => $from_date,
                'to' => $to_date,
                'rows' => is_array($rows) ? count($rows) : 0,
            ]);
            return $rows;
        } catch (\Exception $e) {
            \Log::warning('getEmployeeMonthlyAttendanceFromTable failed', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Public fallback: build attendance list using only weekdays + employee (no SPs).
     * Use when getEmployeeMonthlyAttendance returns empty so dashboard always shows rows.
     */
    public function getEmployeeMonthlyAttendanceSimple($from_date, $to_date, $employee_id)
    {
        $workingDates = $this->buildWorkingDatesFallback($from_date, $to_date);
        if (empty($workingDates)) {
            return [];
        }
        $emp = Employee::where('employee_id', $employee_id)->first();
        $fullName = $emp ? trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')) : '';
        $fingerId = $emp ? ($emp->finger_id ?? '') : '';
        $deptName = '';
        if ($emp && !empty($emp->department_id)) {
            $d = \App\Model\Department::find($emp->department_id);
            $deptName = $d ? $d->department_name : '';
        }
        try {
            $leaveRecords = $this->getEmployeeLeaveRecord($from_date, $to_date, $employee_id);
        } catch (\Throwable $e) {
            $leaveRecords = [];
        }
        $dataFormat = [];
        foreach ($workingDates as $data) {
            $dataFormat[] = [
                'employee_id' => $employee_id,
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
        return $dataFormat;
    }

    /** Last resort: build weekdays from from_date to to_date when number_of_working_days_date returns empty. */
    protected function buildWorkingDatesFallback($from_date, $to_date)
    {
        $workingDate = [];
        $target = strtotime($from_date);
        $end = strtotime($to_date);
        $today = strtotime(date('Y-m-d'));
        while ($target <= $end) {
            $dayName = date("l", $target);
            if ($dayName !== 'Saturday' && $dayName !== 'Sunday') {
                if ($target <= $today) {
                    $workingDate[] = date('Y-m-d', $target);
                }
            }
            $target += (60 * 60 * 24);
        }
        return $workingDate;
    }

	public  function weekly()
	{
		$weeklyHolidays = $this->safeCallStoredProcedureRaw('call SP_getWeeklyHoliday()');
        $weeklyHolidayArray = [];
        foreach ($weeklyHolidays as $weeklyHoliday){
			$weeklyHolidayArray[0]="Saturday";
			 $weeklyHolidayArray[1]="Sunday";
			
			
		}
       

		return $weeklyHolidayArray;
	}
    public function getEmployeeWeekoffRecord($fromdate, $to_date,$employee_id){
        $weeklyHolidays = $this->safeCallStoredProcedureRaw('call Sp_weeklyoff("'.$employee_id.'","'.$fromdate.'","'.$to_date.'")');
       $weeklyHolidayArray = [];
        foreach ($weeklyHolidays as $weeklyHoliday){
			$weeklyHolidayArray="Saturday";
            
			
			
		}
     //   echo 'call Sp_weeklyoff("'.$employee_id.'","'.$fromdate.'","'.$to_date.'")';
     //   var_dump($weeklyHolidays);
        return $weeklyHolidays;
    }		
  public function number_of_working_days_day($from_date, $to_date,$shift_id) {
        $holidays  = $this->safeCallStoredProcedureRaw('call SP_getHoliday("'. $from_date .'","'.$to_date .'","'.$company_id.'")');
        $public_holidays = [];
        foreach ($holidays as $holidays) {
            $start_date = $holidays->from_date;
            $end_date   = $holidays->to_date;
            while (strtotime($start_date) <= strtotime($end_date)) {
                $public_holidays[] = $start_date;
                $start_date = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
            }
        }

        $weeklyHolidays = $this->safeCallStoredProcedureRaw('call SP_getWeeklyHoliday()');
        $weeklyHolidayArray = [];
        foreach ($weeklyHolidays as $weeklyHoliday){
			$weeklyHolidayArray[0]='Sunday';
			//var_dump($shift_id);
			// if($shift_id==1 || $shift_id==2 )
			// {
				// if($weeklyHoliday->day_name=="Saturday" || $weeklyHoliday->day_name=="Sunday" )
				// {
					// $weeklyHolidayArray[0]="Saturday";
					// $weeklyHolidayArray[1]="Sunday";
				// }
			// }
			// else {
				// $weeklyHolidayArray[0]='Sunday';
			// }
			
				
        }

        $target = strtotime($from_date);
        $workingDate = [];

        while ($target <= strtotime(date("Y-m-d", strtotime($to_date)))) {
            //get weekly  holiday name
            $timestamp  = strtotime(date('Y-m-d', $target));
            $dayName    = date("l", $timestamp);
				
            if(!in_array(date('Y-m-d', $target),$public_holidays) && !in_array($dayName,$weeklyHolidayArray)) {
				
					
				
				array_push($workingDate, date('Y-m-d', $target));
            
			
			}
            if(date('Y-m-d') <= date('Y-m-d', $target)){
                break;
            }
            $target += (60 * 60 * 24);
        }
        return $weeklyHoliday->day_name;
    }
    public function number_of_working_days_date($from_date, $to_date,$shift_id,$employee_id,$companyid) {
        $holidays  = $this->safeCallStoredProcedureRaw('call SP_getHoliday("'. $from_date .'","'.$to_date .'","'.$companyid.'")');
     //   var_dump ($holidays);
        $public_holidays = [];
        foreach ($holidays as $holidays) {
            $start_date = $holidays->from_date;
            $end_date   = $holidays->to_date;
            while (strtotime($start_date) <= strtotime($end_date)) {
                $public_holidays[] = $start_date;
                $start_date = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
            }
        }
      
        $weeklyHolidays = $this->safeCallStoredProcedureRaw('call SP_getWeeklyHoliday()');
        $weeklyHolidayArray = [];
        foreach ($weeklyHolidays as $weeklyHoliday){
			$weeklyHolidayArray[0]='Sunday';
			//var_dump($shift_id);
			// if($shift_id==1 || $shift_id==2 )
			// {
				// if($weeklyHoliday->day_name=="Saturday" || $weeklyHoliday->day_name=="Sunday" )
				// {
					// $weeklyHolidayArray[0]="Saturday";
					// $weeklyHolidayArray[1]="Sunday";
				// }
			// }
			// else {
				// $weeklyHolidayArray[0]='Sunday';
			// }
			
				
        }

        $target = strtotime($from_date);
        $workingDate = [];
        $weekoffHolidays = $this->safeCallStoredProcedureRaw('call Sp_weeklyoff("'.$employee_id.'","'.$from_date.'","'.$to_date.'")');
        $weeklyoffHolidayArray = [];
        $weekoff = [];
        $weekend = $to_date;
        foreach ($weekoffHolidays as $weeklyoffHoliday){
            $weekoff = isset($weeklyoffHoliday->weekoff_day) ? explode(",", $weeklyoffHoliday->weekoff_day) : [];
            $weekend = $weeklyoffHoliday->end_date ?? $to_date;
        }
         $weekdate=[];
         $weekdayname=[];
         foreach($weekoff as $weekdays)
            {
              //  echo $weekdays;
              
              if($weekdays=="8")
              {
          $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),7)));
              }
               if($weekdays=="9")
              {
          $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),14)));
              }
               if($weekdays=="10")
              {
          $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),21)));
              }
               if($weekdays=="11")
              {
          $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),28)));
              }
              if($weekdays=="13")
              {
          $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),35)));
              }
                    if($weekdays=="1")
                    {
                $weekdayname[] ="Monday";
                    }
                    if($weekdays=="2")
                    {
                $weekdayname[] ="Tuesday";
                    }
                    if($weekdays=="3")
                    {
                $weekdayname[] ="Wednesday";
                    }
                    if($weekdays=="4")
                    {
                $weekdayname[] ="Thursday";
                    }
                    if($weekdays=="5")
                    {
                $weekdayname[] ="Friday";
                    }
                    if($weekdays=="12")
                    {
                $weekdayname[] ="Sunday";
                    }
                 
            }
            if( $target>strtotime($weekend))
            {
               
               // echo $weekend;
               // echo $from_date;
                $weekdayname=[];
                $weekdate=[];
                //echo "yes";
            }
          //  var_dump($from_date);
            $i=0;
            //var_dump($weekdate);
        while ($target <= strtotime(date("Y-m-d", strtotime($to_date)))) {
            //get weekly  holiday name
            $timestamp  = strtotime(date('Y-m-d', $target));
            $dayName    = date("l", $timestamp);
			//	var_dump(in_array(date('Y-m-d', $target),$weekdate) );
        //  if(!in_array(date('Y-m-d', $target),$public_holidays) && !in_array($dayName,$weeklyHolidayArray) ) {
				
            if(!in_array(date('Y-m-d', $target),$public_holidays) && !in_array(date('Y-m-d', $target),$weekdate) && !in_array($dayName,$weekdayname) ) {
				
				array_push($workingDate, date('Y-m-d', $target));
            
			
			}
            if(date('Y-m-d') <= date('Y-m-d', $target)){
                break;
            }
            $target += (60 * 60 * 24);
            $i++;
        }
        // When Sp_weeklyoff returns no data, $weekoff is empty so the foreach above never runs - build working dates using only public_holidays and weeklyHolidayArray
        if (empty($workingDate) && empty($weekoff)) {
            $target = strtotime($from_date);
            while ($target <= strtotime(date("Y-m-d", strtotime($to_date)))) {
                $dayName = date("l", $target);
                if (!in_array(date('Y-m-d', $target), $public_holidays) && !in_array($dayName, $weeklyHolidayArray)) {
                    if (date('Y-m-d') >= date('Y-m-d', $target)) {
                        array_push($workingDate, date('Y-m-d', $target));
                    }
                }
                if (date('Y-m-d') <= date('Y-m-d', $target)) {
                    break;
                }
                $target += (60 * 60 * 24);
            }
        }
       // var_dump($workingDate);
      return $workingDate;
    }

    public function number_of_working_days($from_date, $to_date,$shift_id,$employee_id,$company_id) {
        $weekoff = [];
        $weekend = null;
        $workingdays = 0;
        $holidays  = $this->safeCallStoredProcedureRaw('call SP_getHoliday("'. $from_date .'","'.$to_date .'","'.$company_id.'")');
        $public_holidays = [];
        foreach ($holidays as $holidays) {
            $start_date = $holidays->from_date;
            $end_date   = $holidays->to_date;
            while (strtotime($start_date) <= strtotime($end_date)) {
                $public_holidays[] = $start_date;
                $start_date = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
            }
        }
      
        $weeklyHolidays = $this->safeCallStoredProcedureRaw('call SP_getWeeklyHoliday()');
        $weeklyHolidayArray = [];
        foreach ($weeklyHolidays as $weeklyHoliday){
			$weeklyHolidayArray[0]='Sunday';
			//var_dump($shift_id);
			// if($shift_id==1 || $shift_id==2 )
			// {
				// if($weeklyHoliday->day_name=="Saturday" || $weeklyHoliday->day_name=="Sunday" )
				// {
					// $weeklyHolidayArray[0]="Saturday";
					// $weeklyHolidayArray[1]="Sunday";
				// }
			// }
			// else {
				// $weeklyHolidayArray[0]='Sunday';
			// }
			
				
        }

        $target = strtotime($from_date);
        $workingDate = [];
        $weekoffHolidays = $this->safeCallStoredProcedureRaw('call Sp_weeklyoff("'.$employee_id.'","'.$from_date.'","'.$to_date.'")');
        $weeklyoffHolidayArray = [];
        $weekoffList = [];
        // var_dump('call Sp_weeklyoff("'.$employee_id.'","'.$from_date.'","'.$to_date.'")');
        foreach ($weekoffHolidays as $weeklyoffHoliday) {
            $weekoffList = explode(",", $weeklyoffHoliday->weekoff_day);
            $weekend = $weeklyoffHoliday->end_date;
        }
        $weekdate = [];
        $weekdayname = [];
        foreach ($weekoffList as $weekdays)
            {
               
                if($weekdays=="8")
                    {
                $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),7)));
                    }
                     if($weekdays=="9")
                    {
                $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),14)));
                    }
                     if($weekdays=="10")
                    {
                $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),21)));
                    }
                     if($weekdays=="11")
                    {
                $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),28)));
                    }
                    if($weekdays=="13")
                    {
                $weekdate[] =date("Y-m-d", strtotime($this->findSaturday(date('m', $target),date('Y', $target),35)));
                    }
                    if($weekdays=="1")
                    {
                $weekdayname[] ="Monday";
                    }
                    if($weekdays=="2")
                    {
                $weekdayname[] ="Tuesday";
                    }
                    if($weekdays=="3")
                    {
                $weekdayname[] ="Wednesday";
                    }
                    if($weekdays=="4")
                    {
                $weekdayname[] ="Thursday";
                    }
                    if($weekdays=="5")
                    {
                $weekdayname[] ="Friday";
                    }
                    if($weekdays=="12")
                    {
                $weekdayname[] ="Sunday";
                    }
                 
            }
            if ($weekend !== null && $target > strtotime($weekend)) {
                // echo $weekend;
                // echo $from_date;
                $weekdayname = [];
                $weekdate = [];
                // echo "yes";
            }
            // var_dump($from_date);
            $i = 0;
            // var_dump($weekdate);
        while ($target <= strtotime(date("Y-m-d", strtotime($to_date)))) {
            // get weekly holiday name
            $timestamp = strtotime(date('Y-m-d', $target));
            $dayName = date("l", $timestamp);
            // var_dump(in_array(date('Y-m-d', $target),$weekdate));
            // if(!in_array(date('Y-m-d', $target),$public_holidays) && !in_array($dayName,$weeklyHolidayArray)) {
            if (!in_array(date('Y-m-d', $target), $public_holidays) && !in_array(date('Y-m-d', $target), $weekdate) && !in_array($dayName, $weekdayname)) {
                // array_push($workingDate, date('Y-m-d', $target));
                $workingdays++;
            }
            if(date('Y-m-d') <= date('Y-m-d', $target)){
                break;
            }
            $target += (60 * 60 * 24);
            $i++;
        }
        return $workingdays;
    }


    public function getEmployeeLeaveRecord($fromdate, $to_date, $employee_id)
    {
        $from_date = date('Y-m-d', strtotime($fromdate));
        $to_date_normalized = date('Y-m-d', strtotime($to_date));
        // Include any approved leave that overlaps the requested range
        $queryResult = LeaveApplication::select('application_from_date', 'application_to_date')
            ->where('status', LeaveStatus::$APPROVE)
            ->where('application_from_date', '<=', $to_date_normalized)
            ->where('application_to_date', '>=', $from_date)
            ->where('employee_id', $employee_id)
            ->get();

        $leaveRecord = [];
        foreach ($queryResult as $value) {
            $start_date = date('Y-m-d', strtotime($value->application_from_date));
            $end_date   = date('Y-m-d', strtotime($value->application_to_date));
            $current = strtotime($start_date);
            $end_ts = strtotime($end_date);
            while ($current <= $end_ts) {
                $day = date('Y-m-d', $current);
                if ($day >= $from_date && $day <= $to_date_normalized) {
                    $leaveRecord[] = $day;
                }
                $current = strtotime('+1 day', $current);
            }
        }
        return $leaveRecord;
    }
 
    public function findSaturday($month,$year,$sat)
    {
       // $year=  // Change the value to use different Year
//$month=date('m'); // Change the value to use different month
//$month=7;
$firstday = new  DateTime("$year-$month-1 0:0:0");
$first_w=$firstday->format('w'); // weekday of firstday 
$saturday1=new DateTime;
$saturday1->setDate($year,$month,$sat-$first_w);
return $saturday1->format('Y-m-d');
    }
    function findFifthSaturday($year, $month) {
        // Initialize a counter for Saturdays and a variable for the current day
        $saturdayCount = 0;
        $currentDay = strtotime("$year-$month-01");
    
        // Loop through the days of the month
        while (date('n', $currentDay) == $month) {
            // Check if the current day is a Saturday (6 is Saturday in PHP's date function)
            if (date('N', $currentDay) == 6) {
                $saturdayCount++;
    
                // Check if it's the 5th Saturday
                // if ($saturdayCount == 5) {
                //     return date('Y-m-d', $currentDay);
                // }
                if ($saturdayCount == 5) {
                    return date('Y-m-d', $date);
                }
            }
    
            // Move to the next day
            $currentDay = strtotime('+1 day', $currentDay);
        }
    
        // If there are not enough Saturdays in the month, return false
        return false;
    }
    public function findAttendanceSummaryReportemployee($month,$empid){
        $data       = findMonthToAllDate($month);
        $employees  = Employee::select(DB::raw('CONCAT(COALESCE(employee.first_name,\'\'),\' \',COALESCE(employee.last_name,\'\')) AS fullName'),'designation_name','finger_id','employee_id','emp_code','location','date_of_joining','bank_name','account_number','pan_number','department_name')
                    ->join('designation','designation.designation_id','employee.designation_id')
                    ->join('department','department.department_id','employee.department_id')
                    ->where('employee_id',$empid)
                    
                    ->where('status',UserStatus::$ACTIVE)->get();

        $start_date = $month.'-01';
        $end_date   = date("Y-m-t", strtotime($start_date));

        $attendance = DB::table('view_employee_in_out_data')->select('finger_print_id','date')->whereBetween('date',[$start_date,$end_date])->get();
        $leave      = LeaveApplication::select('application_from_date','application_to_date','employee_id','leave_type_name')
                    ->join('leave_type','leave_type.leave_type_id','leave_application.leave_type_id')
                    ->where('status',LeaveStatus::$APPROVE)
                    ->where('application_from_date','>=',$start_date)
                    ->where('application_to_date','<=',$end_date)
                    ->get();
        $govtHolidays  = $this->safeCallStoredProcedureRaw('call SP_getHoliday("'. $start_date .'","'.$end_date .'")');
			
        $dataFormat = [];
        $tempArray  = [];
        foreach ($employees as $employee){
            foreach ($data as $key => $value){
                $tempArray['employee_id']      = $employee->employee_id;
                $tempArray['finger_id']        = $employee->finger_id;
                $tempArray['designation_name'] = $employee->designation_name;
                $tempArray['emp_code'] 		   = $employee->emp_code;
                $tempArray['doj'] 		   	   = $employee->date_of_joining;
                $tempArray['department_name'] = $employee->department_name;
                $tempArray['bank_name'] 		= $employee->bank_name;
                $tempArray['account_number'] 	= $employee->account_number;
                $tempArray['pan_number'] 	= $employee->pan_number;
                $tempArray['location'] 		   = $employee->location;
                $tempArray['date']             = $value['date'];
                $tempArray['day']              = $value['day'];
                $tempArray['day_name']         = $value['day_name'];
	
                $hasAttendance = $this->hasEmployeeAttendance($attendance,$employee->finger_id,$value['date']);
               if($hasAttendance){
                   $ifHoliday = $this->ifHoliday($govtHolidays,$value['date']);
                   if($ifHoliday){
                       $tempArray['attendance_status']  = 'present';
                       $tempArray['gov_day_worked']     = 'yes';
                       $tempArray['leave_type']         = '';
					   $ifHolidayname = $this->ifHolidayname($govtHolidays,$value['date']);
					     if($ifHolidayname =='Sunday' or $ifHolidayname =='Saturday')
							{
								 $tempArray['holiday']  ="Week Off";
					
				 
							}
				
							else {
								$tempArray['holiday']  = "National Holiday";
								}
                   }else{
                       $tempArray['attendance_status']  = 'present';
                       $tempArray['gov_day_worked']     = '';
                       $tempArray['gov_day_worked']     = 'no';
                   }
               }else{
                   $hasLeave = $this->ifEmployeeWasLeave($leave,$employee->employee_id,$value['date']);
                   if($hasLeave){
                       $tempArray['attendance_status']  = 'leave';
                       $tempArray['gov_day_worked']     = 'no';
                       $tempArray['leave_type']         = $hasLeave;
                   }else{
                       if($value['date'] > date("Y-m-d")){
                           $tempArray['attendance_status']  = '';
                           $tempArray['gov_day_worked']  	= 'no';
                           $tempArray['leave_type'] 		= '';
                         $tempArray['holiday']  = "";
                       }else{
                           $ifHoliday = $this->ifHoliday($govtHolidays,$value['date']);
                           if($ifHoliday){
							     $ifHolidayname = $this->ifHolidayname($govtHolidays,$value['date']);
							if($ifHolidayname =='Sunday' or $ifHolidayname =='Saturday')
							{
								 $tempArray['holiday']  ="Week Off";
					
				 
							}
				
							else {
								$tempArray['holiday']  = "National Holiday";
								}
                               $tempArray['attendance_status']  = 'holiday';
                               $tempArray['gov_day_worked']     = 'no';
                               $tempArray['leave_type']         = '';
                           }else{
                               $tempArray['attendance_status']  = 'absence';
                               $tempArray['gov_day_worked']     = 'no';
                               $tempArray['leave_type']         = '';
                           }
                       }
                   }
               }
			   		 // $salary      = SalaryDetailSave::select('employee_id','basic_salary','Conveyance','education_allowance','special_allowance','car_Maintenance_allowance','hra','uniform_allowance','medical_allowance','mobile_internet_allowance','provident_fund','esic','labour_welfare_fund','provident_fund_d','esic_d','labour_welfare_fund_d','gross_salary','ctc','net_pay')
                    // ->where('employee_id','=',$employee->employee_id)
                    // ->get();
					 // $salary      = SalaryDetailSave::select('employee_id','basic_salary','Conveyance','education_allowance','special_allowance','car_Maintenance_allowance','hra','uniform_allowance','medical_allowance','mobile_internet_allowance','provident_fund','esic','labour_welfare_fund','provident_fund_d','esic_d','labour_welfare_fund_d','gross_salary','ctc','net_pay')
                    // ->where('employee_id','=',$employee->employee_id )
                    // ->where('from_date','<=',$start_date )
                    // ->where('IFNULL(`to_date`,DATE(NOW()))','>=',$end_date )
                    // ->get();
					$emp_id=$employee->employee_id;
					$salary=DB::select("SELECT sp.*,d.designation_name as designation_name FROM `salary_page` sp  left join designation as d on d.designation_id=sp.`designation` WHERE employee_id=$emp_id and sp.from_date<='$start_date' and IFNULL(sp.to_date,DATE(NOW()))>='$end_date'" );
					               
        foreach ($salary as $value) {
  
                $tempArray['employee_id']  = $value->employee_id;
                $tempArray['basic_salary']  = $value->basic_salary;
                $tempArray['Conveyance']  = $value->Conveyance;
                $tempArray['uniform_allowance']  = $value->uniform_allowance;
                $tempArray['education_allowance']  = $value->education_allowance;
                $tempArray['special_allowance']  = $value->special_allowance;
                $tempArray['car_Maintenance_allowance']  = $value->car_Maintenance_allowance;
                $tempArray['hra']  = $value->hra;
                $tempArray['medical_allowance']  = $value->medical_allowance;
                $tempArray['mobile_internet_allowance']  = $value->mobile_internet_allowance;
                $tempArray['provident_fund']  = $value->provident_fund;
                $tempArray['esic']  = $value->esic;
                $tempArray['labour_welfare_fund']  = $value->labour_welfare_fund;
                $tempArray['provident_fund_d']  = $value->provident_fund_d;
                $tempArray['esic_d']  = $value->esic_d;
                $tempArray['labour_welfare_fund_d']  = $value->labour_welfare_fund_d;
                $tempArray['gross_salary']  = $value->gross_salary;
                $tempArray['ctc']  = $value->ctc;
                $tempArray['net_pay']  = $value->net_pay;
                $tempArray['designation_name']  = $value->designation_name;
            
				//$dataFormat[] = $tempArray;
			
        }
               $dataFormat[$employee->fullName][] = $tempArray;
			   
            }
        }

        return $dataFormat;
    }
    public function findAttendanceSummaryReport($month,$company_id){
        $data       = findMonthToAllDate($month);
        $employees  = Employee::select(DB::raw('CONCAT(COALESCE(employee.first_name,\'\'),\' \',COALESCE(employee.last_name,\'\')) AS fullName'),'designation_name','finger_id','employee_id','work_shift_id')
                    ->join('designation','designation.designation_id','employee.designation_id')
                    ->where('employee.company_id',$company_id)
                    ->where('status',UserStatus::$ACTIVE)->get();

        $start_date = $month.'-01';
        $end_date   = date("Y-m-t", strtotime($start_date));
        $shift= DB::table('work_shift')->select('late_count_time','work_shift_id','end_time','start_time')->get();
        $attendance = DB::table('view_employee_in_out_data')->select('finger_print_id','date','in_time','out_time')->whereBetween('date',[$start_date,$end_date])->get();
        $leave      = LeaveApplication::select('application_from_date','application_to_date','employee_id','leave_type_name')
                    ->join('leave_type','leave_type.leave_type_id','leave_application.leave_type_id')
                    ->where('status',LeaveStatus::$APPROVE)
                    ->where('application_from_date','>=',$start_date)
                    ->where('application_to_date','<=',$end_date)
                    ->get();
        $govtHolidays  = $this->safeCallStoredProcedureRaw('call SP_getHoliday("'. $start_date .'","'.$end_date .'","'.$company_id.'")');
			
        $dataFormat = [];
        $tempArray  = [];
        foreach ($employees as $employee){
            foreach ($data as $key => $value){
           // var_dump($attendance);exit;
          
				//var_dump($keyval);exit;
                $tempArray['employee_id']      = $employee->employee_id;
                $tempArray['finger_id']        = $employee->finger_id;
                $tempArray['designation_name'] = $employee->designation_name;
                $tempArray['date']             = $value['date'];
                $tempArray['day']              = $value['day'];
                //$tempArray['intime']             = $att_value->in_time;
				$ifHolidayname = $this->ifHolidayname($govtHolidays,$value['date']);
				
                $tempArray['day_name']         = $value['day_name'];
               // $tempArray['Holiday']         = $ifHolidayname;
				
				
				
                $hasAttendance = $this->hasEmployeeAttendance($attendance,$employee->finger_id,$value['date']);
                $workindays = $this->number_of_working_days($start_date, $end_date,2,$employee->employee_id,$company_id);
              //  payroll_cmy_name
                $employee_payroll=  DB::table('employee_payroll')->select('payroll_name')
                ->whereRaw('FIND_IN_SET(?,employee_id)',[$employee->employee_id])
                ->get();
                //$this->payroll_cmy_name($employee->employee_id);
               if($hasAttendance){
                   $ifHoliday = $this->ifHoliday($govtHolidays,$value['date']);
                   if($ifHoliday){
					      if($ifHolidayname =='Sunday' or $ifHolidayname =='Saturday')
							{
								 $tempArray['holiday']  ="Week Off";
					
				 
							}
				
							else {
								$tempArray['holiday']  = "National Holiday";
								}
                       $tempArray['attendance_status']  = 'present';
                       $tempArray['gov_day_worked']     = 'yes';
                       $tempArray['leave_type']         = '';
                   }else{
                       $tempArray['attendance_status']  = 'present';
                       $tempArray['gov_day_worked']     = '';
                       $tempArray['gov_day_worked']     = 'no';
                   }
               }else{ 
                   $hasLeave = $this->ifEmployeeWasLeave($leave,$employee->employee_id,$value['date']);
                   if($hasLeave){
                       $tempArray['attendance_status']  = 'leave';
                       $tempArray['gov_day_worked']     = 'no';
                       $tempArray['leave_type']         = $hasLeave;
                   }else{
                       if($value['date'] > date("Y-m-d")){
                           $tempArray['attendance_status']  = '';
                           $tempArray['gov_day_worked']  	= 'no';
                           $tempArray['leave_type'] 		= '';
						   $tempArray['holiday']=				'';
               
                       }else{
                           $ifHoliday = $this->ifHoliday($govtHolidays,$value['date']);
                           if($ifHoliday){
							   $ifHolidayname = $this->ifHolidayname($govtHolidays,$value['date']);
							if($ifHolidayname =='Sunday' or $ifHolidayname =='Saturday')
							{
								 $tempArray['holiday']  ="Week Off";
					
				 
							}
				
							else {
								$tempArray['holiday']  = "National Holiday";
								}					
                               $tempArray['attendance_status']  = "holiday";
							   
                              
                               $tempArray['gov_day_worked']     = 'no';
                               $tempArray['leave_type']         = '';
                           }else{
                               $tempArray['attendance_status']  = 'absence';
                               $tempArray['gov_day_worked']     = 'no';
                               $tempArray['leave_type']         = '';
                           }
                       }
                   }
               
			   	}
                  // var_dump($employee->work_shift_id);
                $tempArray['intime']=$this->intimeEmployee($attendance,$employee->finger_id,$value['date']);
                $tempArray['out_time']=$this->outimeEmployee($attendance,$employee->finger_id,$value['date']);
              $tempArray['latetime']=$this->shiftlatetime($shift,$employee->work_shift_id);
              $tempArray['end_time']=$this->shiftendtime($shift,$employee->work_shift_id);
              $tempArray['start_time']=$this->shiftstarttime($shift,$employee->work_shift_id);
              $tempArray['workindays']=$workindays;
              foreach($employee_payroll as $ep)
              {
                $tempArray['employee_payroll']=$ep->payroll_name;
              }
            
                
               $dataFormat[$employee->fullName][] = $tempArray;
			
            
            }
        }

        return $dataFormat;
    }
    public function test()
    {

    }
    public function findAttendancetotalSummaryReport($month,$company_id){
        $data       = findMonthToAllDate($month);
        $curyear = date('Y');
        $monthcom = date("m",strtotime($month));
        $totataldats= $this->get_days_in_month($monthcom,$curyear);
        $employees  = Employee::select(DB::raw('CONCAT(COALESCE(employee.first_name,\'\'),\' \',COALESCE(employee.last_name,\'\')) AS fullName'),'designation_name','finger_id','employee_id','work_shift_id','date_of_joining')
                    ->join('designation','designation.designation_id','employee.designation_id')
                    ->where('employee.company_id',$company_id)
                    ->where('status',UserStatus::$ACTIVE)->get();

        $start_date = $month.'-01';
        $end_date   = date("Y-m-t", strtotime($start_date));
        $shift= DB::table('work_shift')->select('late_count_time','work_shift_id','end_time','start_time')->get();
        $attendance = DB::table('view_employee_in_out_data')->select('finger_print_id','date','in_time','out_time')->whereBetween('date',[$start_date,$end_date])->get();
        $leave      = LeaveApplication::select('application_from_date','application_to_date','employee_id','leave_type_name')
                    ->join('leave_type','leave_type.leave_type_id','leave_application.leave_type_id')
                    ->where('status',LeaveStatus::$APPROVE)
                    ->where('application_from_date','>=',$start_date)
                    ->where('application_to_date','<=',$end_date)
                    ->get();
        $govtHolidays  = $this->safeCallStoredProcedureRaw('call SP_getHoliday("'. $start_date .'","'.$end_date .'","'.$company_id.'")');
			
        $dataFormat = [];
        $tempArray  = [];
        foreach ($employees as $employee){
            foreach ($data as $key => $value){
           // var_dump($attendance);exit;
          
				//var_dump($keyval);exit;
                $tempArray['employee_id']      = $employee->employee_id;
                $tempArray['finger_id']        = $employee->finger_id;
                $tempArray['designation_name'] = $employee->designation_name;
                $tempArray['joining_date'] = $employee->date_of_joining;
                $tempArray['date']             = $value['date'];
                $tempArray['day']              = $value['day'];
                //$tempArray['intime']             = $att_value->in_time;
				$ifHolidayname = $this->ifHolidayname($govtHolidays,$value['date']);
				
                $tempArray['day_name']         = $value['day_name'];
               // $tempArray['Holiday']         = $ifHolidayname;
				
				
				
                $hasAttendance = $this->hasEmployeeAttendance($attendance,$employee->finger_id,$value['date']);
                $workindays = $this->number_of_working_days($start_date, $end_date,2,$employee->employee_id,$company_id);
                $jdate=date("d",strtotime($employee->date_of_joining));
                echo $employee->date_of_joining;exit;
                $jadate=date("Y-m",strtotime($employee->date_of_joining));
                
                $m=0;
                // if(strlen($month)==1)
                // {
                //     $m="0".$month;
                // }
               
                // if($jadate==date("Y-".$monthcom))
                // {
                //    // echo $workindays;
                //     $totataldats =$totataldats-$jdate;
                // }
              //  payroll_cmy_name
                $employee_payroll=  DB::table('employee_payroll')->select('payroll_name')
                ->whereRaw('FIND_IN_SET(?,employee_id)',[$employee->employee_id])
                ->get();
                //$this->payroll_cmy_name($employee->employee_id);
               if($hasAttendance){
                   $ifHoliday = $this->ifHoliday($govtHolidays,$value['date']);
                   if($ifHoliday){
					      if($ifHolidayname =='Sunday' or $ifHolidayname =='Saturday')
							{
								 $tempArray['holiday']  ="Week Off";
					
				 
							}
				
							else {
								$tempArray['holiday']  = "National Holiday";
								}
                       $tempArray['attendance_status']  = 'present';
                       $tempArray['gov_day_worked']     = 'yes';
                       $tempArray['leave_type']         = '';
                   }else{
                       $tempArray['attendance_status']  = 'present';
                       $tempArray['gov_day_worked']     = '';
                       $tempArray['gov_day_worked']     = 'no';
                   }
               }else{ 
                   $hasLeave = $this->ifEmployeeWasLeave($leave,$employee->employee_id,$value['date']);
                   if($hasLeave){
                       $tempArray['attendance_status']  = 'leave';
                       $tempArray['gov_day_worked']     = 'no';
                       $tempArray['leave_type']         = $hasLeave;
                   }else{
                       if($value['date'] > date("Y-m-d")){
                           $tempArray['attendance_status']  = '';
                           $tempArray['gov_day_worked']  	= 'no';
                           $tempArray['leave_type'] 		= '';
						   $tempArray['holiday']=				'';
               
                       }else{
                           $ifHoliday = $this->ifHoliday($govtHolidays,$value['date']);
                           if($ifHoliday){
							   $ifHolidayname = $this->ifHolidayname($govtHolidays,$value['date']);
							if($ifHolidayname =='Sunday' or $ifHolidayname =='Saturday')
							{
								 $tempArray['holiday']  ="Week Off";
					
				 
							}
				
							else {
								$tempArray['holiday']  = "National Holiday";
								}					
                               $tempArray['attendance_status']  = "holiday";
							   
                              
                               $tempArray['gov_day_worked']     = 'no';
                               $tempArray['leave_type']         = '';
                           }else{
                               $tempArray['attendance_status']  = 'absence';
                               $tempArray['gov_day_worked']     = 'no';
                               $tempArray['leave_type']         = '';
                           }
                       }
                   }
               
			   	}
                  // var_dump($employee->work_shift_id);
                $tempArray['intime']=$this->intimeEmployee($attendance,$employee->finger_id,$value['date']);
                $tempArray['out_time']=$this->outimeEmployee($attendance,$employee->finger_id,$value['date']);
              $tempArray['latetime']=$this->shiftlatetime($shift,$employee->work_shift_id);
              $tempArray['end_time']=$this->shiftendtime($shift,$employee->work_shift_id);
              $tempArray['start_time']=$this->shiftstarttime($shift,$employee->work_shift_id);
              $tempArray['workindays']=$workindays;
              $tempArray['monthdays']=$totataldats;
              $tempArray['monthcom']=$monthcom;
              foreach($employee_payroll as $ep)
              {
                $tempArray['employee_payroll']=$ep->payroll_name;
              }
            
                
               $dataFormat[$employee->fullName][] = $tempArray;
			
            
            }
        }

        return $dataFormat;
       // return "yes"
    }

    public function findAttendanceSummarypayReport($month,$company_id){
        $data       = findMonthToAllDate($month);
        $employees  = Employee::select(DB::raw('CONCAT(COALESCE(employee.first_name,\'\'),\' \',COALESCE(employee.last_name,\'\')) AS fullName'),'designation_name','finger_id','employee_id','emp_code','location')
                    ->join('designation','designation.designation_id','employee.designation_id')
                    ->where('employee.company_id',$company_id)
                    ->where('status',UserStatus::$ACTIVE)->get();

        $start_date = $month.'-01';
        $end_date   = date("Y-m-t", strtotime($start_date));

        $attendance = DB::table('view_employee_in_out_data')->select('finger_print_id','date')->whereBetween('date',[$start_date,$end_date])->get();
      
        $leave      = LeaveApplication::select('application_from_date','application_to_date','employee_id','leave_type_name')
                    ->join('leave_type','leave_type.leave_type_id','leave_application.leave_type_id')
                    ->where('status',LeaveStatus::$APPROVE)
                    ->where('application_from_date','>=',$start_date)
                    ->where('application_to_date','<=',$end_date)
                    ->get();
        $govtHolidays  = $this->safeCallStoredProcedureRaw('call SP_getHoliday("'. $start_date .'","'.$end_date .'","'.$company_id.'")');
			
        $dataFormat = [];
        $tempArray  = [];
        foreach ($employees as $employee){
            foreach ($data as $key => $value){
                $tempArray['employee_id']      = $employee->employee_id;
                $tempArray['finger_id']        = $employee->finger_id;
                $tempArray['designation_name'] = $employee->designation_name;
                $tempArray['emp_code'] 		   = $employee->emp_code;
                $tempArray['location'] 		   = $employee->location;
                $tempArray['date']             = $value['date'];
                $tempArray['day']              = $value['day'];
                $tempArray['day_name']         = $value['day_name'];
                

                $hasAttendance = $this->hasEmployeeAttendance($attendance,$employee->finger_id,$value['date']);
               if($hasAttendance){
                   $ifHoliday = $this->ifHoliday($govtHolidays,$value['date']);
           //        $iflatetime=$this->shiftlatetime($shift,$employee->work_shift_id);
                   if($ifHoliday){
                       
                       $tempArray['attendance_status']  = 'present';
                       $tempArray['gov_day_worked']     = 'yes';
                       $tempArray['leave_type']         = '';
					     if($ifHolidayname =='Sunday' or $ifHolidayname =='Saturday')
							{
								 $tempArray['holiday']  ="Week Off";
					
				 
							}
				
							else {
								$tempArray['holiday']  = "National Holiday";
								}
                   }else{
                       $tempArray['attendance_status']  = 'present';
                       $tempArray['gov_day_worked']     = '';
                       $tempArray['gov_day_worked']     = 'no';
                   }
               }else{
                   $hasLeave = $this->ifEmployeeWasLeave($leave,$employee->employee_id,$value['date']);
                   if($hasLeave){
                       $tempArray['attendance_status']  = 'leave';
                       $tempArray['gov_day_worked']     = 'no';
                       $tempArray['leave_type']         = $hasLeave;
                   }else{
                       if($value['date'] > date("Y-m-d")){
                           $tempArray['attendance_status']  = '';
                           $tempArray['gov_day_worked']  	= 'no';
                           $tempArray['leave_type'] 		= '';
                         $tempArray['holiday']  = "";
                       }else{
                           $ifHoliday = $this->ifHoliday($govtHolidays,$value['date']);
                           if($ifHoliday){
							     $ifHolidayname = $this->ifHolidayname($govtHolidays,$value['date']);
							if($ifHolidayname =='Sunday' or $ifHolidayname =='Saturday')
							{
								 $tempArray['holiday']  ="Week Off";
					
				 
							}
				
							else {
								$tempArray['holiday']  = "National Holiday";
								}
                               $tempArray['attendance_status']  = 'holiday';
                               $tempArray['gov_day_worked']     = 'no';
                               $tempArray['leave_type']         = '';
                           }else{
                               $tempArray['attendance_status']  = 'absence';
                               $tempArray['gov_day_worked']     = 'no';
                               $tempArray['leave_type']         = '';
                           }
                       }
                   }
               }
			   		 $salary      = SalaryDetailSave::select('employee_id','basic_salary','Conveyance','education_allowance','special_allowance','car_Maintenance_allowance','hra','uniform_allowance','medical_allowance','mobile_internet_allowance','provident_fund','esic','labour_welfare_fund','provident_fund_d','esic_d','labour_welfare_fund_d','gross_salary','ctc','net_pay')
                    ->where('employee_id','=',$employee->employee_id)
                    ->get();
					               
        foreach ($salary as $value) {
  
                $tempArray['employee_id']  = $value->employee_id;
                $tempArray['basic_salary']  = $value->basic_salary;
                $tempArray['Conveyance']  = $value->Conveyance;
                $tempArray['uniform_allowance']  = $value->uniform_allowance;
                $tempArray['education_allowance']  = $value->education_allowance;
                $tempArray['special_allowance']  = $value->special_allowance;
                $tempArray['car_Maintenance_allowance']  = $value->car_Maintenance_allowance;
                $tempArray['hra']  = $value->hra;
                $tempArray['medical_allowance']  = $value->medical_allowance;
                $tempArray['mobile_internet_allowance']  = $value->mobile_internet_allowance;
                $tempArray['provident_fund']  = $value->provident_fund;
                $tempArray['esic']  = $value->esic;
                $tempArray['labour_welfare_fund']  = $value->labour_welfare_fund;
                $tempArray['provident_fund_d']  = $value->provident_fund_d;
                $tempArray['esic_d']  = $value->esic_d;
                $tempArray['labour_welfare_fund_d']  = $value->labour_welfare_fund_d;
                $tempArray['gross_salary']  = $value->gross_salary;
                $tempArray['ctc']  = $value->ctc;
                $tempArray['net_pay']  = $value->net_pay;
            
				//$dataFormat[] = $tempArray;
			
        }
               $dataFormat[$employee->fullName][] = $tempArray;
			   
            }
        }

        return $dataFormat;
    }

    public function hasEmployeeAttendance($attendance, $finger_print_id,$date) {
        foreach ($attendance as $key => $val) {
            if (($val->finger_print_id == $finger_print_id && $val->date == $date)) {
                return true;
            }
        }
        return false;
    }
     public function intimeEmployee($attendance, $finger_print_id,$date) {
        foreach ($attendance as $key => $val) {
            if (($val->finger_print_id == $finger_print_id && $val->date == $date)) {
                return $val->in_time;
            }
        }
        return 0;
    }
    public function outimeEmployee($attendance, $finger_print_id,$date) {
        foreach ($attendance as $key => $val) {
            if (($val->finger_print_id == $finger_print_id && $val->date == $date)) {
                return $val->out_time;
            }
        }
        return 0;
    }
    public function shiftlatetime($shift, $work_shift) {
      
        foreach ($shift as $key => $val) {
            if (($val->work_shift_id == $work_shift )) {
               
                return $val->late_count_time;
            }
        }
        return 0;
    }
    public function shiftendtime($shift, $work_shift) {
      
        foreach ($shift as $key => $val) {
            if (($val->work_shift_id == $work_shift )) {
               
                return $val->end_time;
            }
        }
        return 0;
    }
    public function shiftstarttime($shift, $work_shift) {
      
        foreach ($shift as $key => $val) {
            if (($val->work_shift_id == $work_shift )) {
               
                return $val->start_time;
            }
        }
        return 0;
    }



    public function ifEmployeeWasLeave($leave, $employee_id,$date){
        $leaveRecord = [];
        $temp        = [];
        foreach ($leave as $value) {
            if($employee_id == $value->employee_id) {
                $start_date = $value->application_from_date;
                $end_date   = $value->application_to_date;
                while (strtotime($start_date) <= strtotime($end_date)) {
                    $temp['employee_id']        = $employee_id;
                    $temp['date']               = $start_date;
                    $temp['leave_type_name']    = $value->leave_type_name;
                    $leaveRecord[]              = $temp;
                    $start_date                 = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
                }
            }
        }

        foreach ($leaveRecord as $val){
            if (($val['employee_id'] == $employee_id && $val['date'] == $date)) {
                return $val['leave_type_name'];
            }
        }

        return false;
    }

    public function payroll_cmy_name($employee_id){
        $leaveRecord = [];
        $temp        = [];
       $payroll= DB::table('employee_payroll')->select('payroll_name')
                ->whereIn('employee_id',array($employee_id))
                ->get();
        foreach ($payroll as $value) {
           
            return $value->payroll_name;
        }

       

        return false;
    }

	
    public function ifHoliday($govtHolidays,$date){
        $govt_holidays = [];
        foreach ($govtHolidays as $holidays) {
            $start_date = $holidays->from_date;
            $end_date   = $holidays->to_date;
            while (strtotime($start_date) <= strtotime($end_date)) {
                $govt_holidays[] = $start_date;
                $start_date = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
            }
        }

        foreach ($govt_holidays as $val){
            if ($val == $date) {
                return true;
            }
        }

        $weeklyHolidays = $this->safeCallStoredProcedureRaw('call SP_getWeeklyHoliday()');
        $timestamp  = strtotime($date);
        $dayName    = date("l", $timestamp);
        foreach ($weeklyHolidays as $v){
			if($v->day_name == $dayName){
				return true;
			}
        }

        return false;
    }

 public function ifHolidayname($govtHolidays,$date){
        $govt_holidays = [];
        $govt_day = [];
        foreach ($govtHolidays as $holidays) {
            $start_date = $holidays->from_date;
            $comment = $holidays->comment;
            $end_date   = $holidays->to_date;
            while (strtotime($start_date) <= strtotime($end_date)) {
                $govt_holidays[] = $start_date;
                $govt_day[] = $comment;
                $start_date = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
            }
        }

        foreach ($govt_holidays as $val){
			 foreach ($govt_day as $hval){
            if ($val == $date) {
				
					  return $hval;
				
				 
			}
            }
        }

        $weeklyHolidays = $this->safeCallStoredProcedureRaw('call SP_getWeeklyHoliday()');
        $timestamp  = strtotime($date);
        $dayName    = date("l", $timestamp);
        foreach ($weeklyHolidays as $v){
			if($v->day_name == $dayName){
				return $dayName;
			}
        }

        return false;
    }
    public function get_days_in_month($month, $year)
    {
        if ($month == "02")
        {
            if ($year % 4 == 0) return 29;
            else return 28;
        }
        else if ($month == "01" || $month == "03" || $month == "05" || $month == "07" || $month == "08" || $month == "10" || $month == "12") return 31;
        else return 30;
    }
}
