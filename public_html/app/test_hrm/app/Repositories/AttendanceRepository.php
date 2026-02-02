<?php
namespace App\Repositories;

use App\Lib\Enumerations\LeaveStatus;

use App\Lib\Enumerations\UserStatus;

use Illuminate\Support\Facades\DB;

use App\Model\LeaveApplication;

use App\Model\Employee;

use App\Model\SalaryDetailSave;


class AttendanceRepository
{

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

    public function getEmployeeDailyAttendance($date=false){
       if($date){
           $data = dateConvertFormtoDB($date);
       }else {
           $data = date("Y-m-d");
       }
       $queryResults =  DB::select("call `Sp_Daily_Attendance_Report`('".$data."')");
       $results = [];
       foreach ($queryResults as $value){
          $results[$value->department_name][] = $value;
       }
        return $results;
    }

    public function getEmployeeMonthlyAttendance($from_date, $to_date,$employee_id){
        $monthlyAttendanceData  = DB::select("CALL `SP_monthlyAttendance`('".$employee_id."','".$from_date."','".$to_date."')");
        $workingDates           = $this->number_of_working_days_date($from_date, $to_date,2);
        $employeeLeaveRecords   = $this->getEmployeeLeaveRecord($from_date, $to_date,$employee_id);

        $dataFormat = [];
        $tempArray  = [];
		$start_date = date('m',strtotime($from_date)).'-01';
        $end_date   = date("Y-m-t", strtotime($start_date));
		        $govtHolidays  = DB::select(DB::raw('call SP_getHoliday("'. $start_date .'","'.$end_date .'")'));

	
        if($workingDates && $monthlyAttendanceData) {
            foreach ($workingDates as $data) {
				
				 $flag=0;
				foreach ($monthlyAttendanceData as $value) {
                    if ($data == $value->date) {

                        $flag = 1;
                        break;
                    }
                }
				 $ifHolidayname =$this->weekly();
				// var_dump($ifHolidayname);
				 
		// if($ifHolidayname =='Sunday' or $ifHolidayname =='Saturday')
							// {
								 // $tempArray['holiday']  ="Week Off";
					
				 
							// }
                if ($flag == 0) {
					
                    $tempArray['employee_id']       = $value->employee_id;
                    $tempArray['fullName']          = $value->fullName;
                    $tempArray['department_name']   = $value->department_name;
                    $tempArray['finger_print_id']   = $value->finger_print_id;
                    $tempArray['date']              = $data;
                    $tempArray['working_time']      = '';
                    $tempArray['in_time']           = '';
                    $tempArray['out_time']          = '';
					$tempArray['dayname']          = "";
					$tempArray['shift_id']          = "";
                    $tempArray['lateCountTime']     = '';
                    $tempArray['ifLate']            = '';
                    $tempArray['totalLateTime']     = '';
                    $tempArray['workingHour']       = '';
                    if (in_array($data, $employeeLeaveRecords)) {
                        $tempArray['action']        = 'Leave';
                    } else {
                        $tempArray['action']        = 'Absence';
                    }
                    $dataFormat[] = $tempArray;
                } else {
				
                    $tempArray['employee_id']       = $value->employee_id;
                    $tempArray['fullName']          = $value->fullName;
                    $tempArray['department_name']   = $value->department_name;
                    $tempArray['finger_print_id']   = $value->finger_print_id;
                    $tempArray['date']              = $value->date;
                    $tempArray['working_time']      = $value->working_time;
                    $tempArray['in_time']           = $value->in_time;
                    $tempArray['out_time']          = $value->out_time;
                    $tempArray['dayname']          = $ifHolidayname;
                  //  $tempArray['shift_id']          = $shift_id;
                    $tempArray['lateCountTime']     = $value->lateCountTime;
                    $tempArray['ifLate']            = $value->ifLate;
                    $tempArray['totalLateTime']     = $value->totalLateTime;
                    $tempArray['workingHour']       = $value->workingHour;
                    $tempArray['action']            = '';
                    $dataFormat[]                   = $tempArray;
                }
            }
        }

       return $dataFormat;

    }

	public  function weekly()
	{
		$weeklyHolidays = DB::select(DB::raw('call SP_getWeeklyHoliday()'));
        $weeklyHolidayArray = [];
        foreach ($weeklyHolidays as $weeklyHoliday){
			$weeklyHolidayArray[0]="Saturday";
			 $weeklyHolidayArray[1]="Sunday";
			
			
		}
		return $weeklyHolidayArray;
	}		
  public function number_of_working_days_day($from_date, $to_date,$shift_id) {
        $holidays  = DB::select(DB::raw('call SP_getHoliday("'. $from_date .'","'.$to_date .'")'));
        $public_holidays = [];
        foreach ($holidays as $holidays) {
            $start_date = $holidays->from_date;
            $end_date   = $holidays->to_date;
            while (strtotime($start_date) <= strtotime($end_date)) {
                $public_holidays[] = $start_date;
                $start_date = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
            }
        }

        $weeklyHolidays = DB::select(DB::raw('call SP_getWeeklyHoliday()'));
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
    public function number_of_working_days_date($from_date, $to_date,$shift_id) {
        $holidays  = DB::select(DB::raw('call SP_getHoliday("'. $from_date .'","'.$to_date .'")'));
        $public_holidays = [];
        foreach ($holidays as $holidays) {
            $start_date = $holidays->from_date;
            $end_date   = $holidays->to_date;
            while (strtotime($start_date) <= strtotime($end_date)) {
                $public_holidays[] = $start_date;
                $start_date = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
            }
        }

        $weeklyHolidays = DB::select(DB::raw('call SP_getWeeklyHoliday()'));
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
        return $workingDate;
    }



    public function getEmployeeLeaveRecord($from_date, $to_date,$employee_id){
        $queryResult = LeaveApplication::select('application_from_date','application_to_date')
                        ->where('status',LeaveStatus::$APPROVE)
                        ->where('application_from_date','>=',$from_date)
                        ->where('application_to_date','<=',$to_date)
                        ->where('employee_id',$employee_id)
                        ->get();
        $leaveRecord = [];
        foreach ($queryResult as $value) {
            $start_date = $value->application_from_date;
            $end_date   = $value->application_to_date;
            while (strtotime($start_date) <= strtotime($end_date)) {
                $leaveRecord[] = $start_date;
                $start_date = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
            }
        }
        return $leaveRecord;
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
        $govtHolidays  = DB::select(DB::raw('call SP_getHoliday("'. $start_date .'","'.$end_date .'")'));
			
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
    public function findAttendanceSummaryReport($month){
        $data       = findMonthToAllDate($month);
        $employees  = Employee::select(DB::raw('CONCAT(COALESCE(employee.first_name,\'\'),\' \',COALESCE(employee.last_name,\'\')) AS fullName'),'designation_name','finger_id','employee_id')
                    ->join('designation','designation.designation_id','employee.designation_id')
                    ->where('status',UserStatus::$ACTIVE)->get();

        $start_date = $month.'-01';
        $end_date   = date("Y-m-t", strtotime($start_date));

        $attendance = DB::table('view_employee_in_out_data')->select('finger_print_id','date','in_time','out_time')->whereBetween('date',[$start_date,$end_date])->get();
        $leave      = LeaveApplication::select('application_from_date','application_to_date','employee_id','leave_type_name')
                    ->join('leave_type','leave_type.leave_type_id','leave_application.leave_type_id')
                    ->where('status',LeaveStatus::$APPROVE)
                    ->where('application_from_date','>=',$start_date)
                    ->where('application_to_date','<=',$end_date)
                    ->get();
        $govtHolidays  = DB::select(DB::raw('call SP_getHoliday("'. $start_date .'","'.$end_date .'")'));
			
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
                $tempArray['intime']=$this->intimeEmployee($attendance,$employee->finger_id,$value['date']);
                $tempArray['out_time']=$this->outimeEmployee($attendance,$employee->finger_id,$value['date']);
			   
               $dataFormat[$employee->fullName][] = $tempArray;
			
            
            }
        }

        return $dataFormat;
    }

    public function findAttendanceSummarypayReport($month){
        $data       = findMonthToAllDate($month);
        $employees  = Employee::select(DB::raw('CONCAT(COALESCE(employee.first_name,\'\'),\' \',COALESCE(employee.last_name,\'\')) AS fullName'),'designation_name','finger_id','employee_id','emp_code','location')
                    ->join('designation','designation.designation_id','employee.designation_id')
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
        $govtHolidays  = DB::select(DB::raw('call SP_getHoliday("'. $start_date .'","'.$end_date .'")'));
			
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

        $weeklyHolidays = DB::select(DB::raw('call SP_getWeeklyHoliday()'));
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

        $weeklyHolidays = DB::select(DB::raw('call SP_getWeeklyHoliday()'));
        $timestamp  = strtotime($date);
        $dayName    = date("l", $timestamp);
        foreach ($weeklyHolidays as $v){
			if($v->day_name == $dayName){
				return $dayName;
			}
        }

        return false;
    }

}
