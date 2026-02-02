<?php
namespace App\Repositories;

use Illuminate\Support\Facades\DB;

use App\Model\LeaveApplication;

use App\Model\EarnLeaveRule;
use App\Model\CausalLeaveRule;

use App\Model\LeaveType;

use App\Model\Employee;
use App\Model\Employee_Earn;
use App\Traits\SafeStoredProcedureTrait;
use Mail;


class LeaveRepository
{
    use SafeStoredProcedureTrait;

    public function calculateTotalNumberOfLeaveDays($application_from_date,$application_to_date,$select_day,$company_id){

        $holidays  = $this->safeCallStoredProcedureRaw('call SP_getHoliday("'. $application_from_date .'","'.$application_to_date .'","'.$company_id.'")');
        $public_holidays = [];
        foreach ($holidays as $holidays) {
            $start_date = $holidays->from_date;
            $end_date = $holidays->to_date;
            while (strtotime($start_date) <= strtotime($end_date)) {
                $public_holidays[] = $start_date;
                $start_date = date("Y-m-d", strtotime("+1 day", strtotime($start_date)));
            }
        }

        $weeklyHolidays = $this->safeCallStoredProcedureRaw('call SP_getWeeklyHoliday()');
        $weeklyHolidayArray = [];
        foreach ($weeklyHolidays as $weeklyHoliday){
            $weeklyHolidayArray[]=$weeklyHoliday->day_name;
        }
		
        $target = strtotime($application_from_date);
        $countDay = 0;
		if($select_day=="Half")
		{
			$countDay=0.5;
		}
		else 
		{
	while ($target <= strtotime(date("Y-m-d", strtotime($application_to_date)))) {

            $value = date("Y-m-d", $target);
            $target += (60 * 60 * 24);

            //get weekly  holiday name
            $timestamp = strtotime($value);
            $dayName = date("l", $timestamp);

            //if not in holidays and not in weekly  holidays
            if (!in_array($value, $public_holidays) && !in_array($dayName,$weeklyHolidayArray)) {
                $countDay++;
            }
			else if($dayName=="Saturday")
			{
				$countDay++;
			}
        }
		}
        return $countDay;
    }

 public function Employeearn($employee_id){
      
			$employeeInfo= Employee_Earn::where('employee_id',$employee_id)->first();
            $earnleave=0;
            if($employeeInfo!=null)
			    $earnleave=$employeeInfo->balance;
          //  var_dump($earnleave);exit;
            return $earnleave;
        }
    

    public function calculateEmployeeLeaveBalance($leave_type_id,$employee_id,$company_id){
        if($leave_type_id == 1){
            return $this->calculateEmployeeEarnLeave($leave_type_id,$employee_id,$company_id);
        }
		else if($leave_type_id == 2){
            return $this->calculateEmployeeCausalLeave($leave_type_id,$employee_id,$company_id);
        }
		else if($leave_type_id == 10){
           $leaveType = DB::select("SELECT sum(`credit`) as totalleave FROM `compoff` WHERE employee_id='$employee_id'  and  `to_date` >= CURDATE() ");
            $leaveBalance = $this->safeCallStoredProcedureRaw('call SP_calculateEmployeeLeaveBalance(' . $employee_id . ',10)');
            return $leaveType[0]->totalleave;
        }
		else {
            $leaveType = LeaveType::where('leave_type_id', $leave_type_id)
            ->where('company_id',$company_id)
            ->first();
            $leaveBalance = $this->safeCallStoredProcedureRaw('call SP_calculateEmployeeLeaveBalance(' . $employee_id . ',' . $leave_type_id . ')');
            return $leaveType->num_of_day - $leaveBalance[0]->totalNumberOfDays;
        }
    }

public function calculateEmployeeCausalLeave($leave_type_id,$employee_id,$company_id,$action=false){

        $employeeInfo          = Employee::where('employee_id',$employee_id)->first();
        $joiningYearAndMonth   = explode('-',$employeeInfo->date_of_joining);

        $joiningYear    = $joiningYearAndMonth[0];
        $joiningMonth   = (int) $joiningYearAndMonth[1];

        $currentYear    = date("Y");
        $currentMonth   = (int) date("m");

         $totalMonth = 0;
			// for($i = 1;$i<=$currentMonth;$i++){
                // $totalMonth +=1;
            // }
        if($joiningYear == $currentYear){
            for($i = $joiningMonth;$i < $currentMonth;$i++){
                $totalMonth +=1;
            }
        }else{
           for($i = 1;$i <= $currentMonth;$i++){
               $totalMonth +=1;
           }
        }


        $ifExpenseLeave = LeaveApplication::select(DB::raw('IFNULL(SUM(leave_application.number_of_day), 0) as number_of_day'))
                        ->where('employee_id',$employee_id)
                        ->where('leave_type_id',$leave_type_id)
                        ->where('status',2)
                        ->whereBetween('approve_date',[date("Y-01-01"),date("Y-12-31")])
                        ->first();

        $earnLeaveRule = CausalLeaveRule::where('company_id',$company_id)->first();
        $casual;
        if(isset($earnLeaveRule))
        {
            $casual=$earnLeaveRule->day_of_causal_leave;
        }
        else {
            $casual=0;
        }
    //     $casual += ($totalMonth - 1) * 0.5;

    // // Check if the current quarter has passed and adjust casual leave accordingly
    // $currentQuarter = ceil($currentMonth / 3);
    // if ($currentQuarter > 1) {
    //     $casual += ($currentQuarter - 1) * 1.5 - ($currentQuarter - 2) * 0.5;
    // }
    $currentMonth = date('n');
    $current=$this->getCurrentQuarter();
    $m;
    $startm;
    if($current==1)
    {
        $startm="01";
        if($currentMonth==1)
        {
        $casual=$earnLeaveRule->day_of_causal_leave;
        $m="01";
        }
        else if($currentMonth==2)
        {
        $casual=$earnLeaveRule->day_of_causal_leave*2;
        $m="02";
        }
        else
        {
        $casual=$earnLeaveRule->day_of_causal_leave*3;
        $m="03";
        }
    }
    else if($current==2)
    {
        $startm="04";
        if($currentMonth==4)
        {
        $casual=$earnLeaveRule->day_of_causal_leave;
        $m="04";
    }       
        else if($currentMonth==5)
        {
        $casual=$earnLeaveRule->day_of_causal_leave*2;
        $m="05";
        }
        else
        {
        $casual=$earnLeaveRule->day_of_causal_leave*3;
        $m="06";
        }
    }
    else if($current==3)
    { $startm="07";
        if($currentMonth==7)
        {
        $casual=$earnLeaveRule->day_of_causal_leave;
        $m="07";
        }
        else if($currentMonth==8)
        {
        $casual=$earnLeaveRule->day_of_causal_leave*2;
        $m="08";
        }
        else
        {        
        $casual=$earnLeaveRule->day_of_causal_leave*3;
        $m="09";
        }
        
    }
    else{
        $startm="10";
        if($currentMonth==10)
        {
        $casual=$earnLeaveRule->day_of_causal_leave;
        $m="10";
        }
        else if($currentMonth==11)
        {
        $casual=$earnLeaveRule->day_of_causal_leave*2;
        $m="11";
        }
        else
        {
        $casual=$earnLeaveRule->day_of_causal_leave*3;
        $m="12";
        }
    }    $ifExpenseLeave = LeaveApplication::select(DB::raw('IFNULL(SUM(leave_application.number_of_day), 0) as number_of_day'))
    ->where('employee_id',$employee_id)
    ->where('leave_type_id',2)
    ->where('status',2)
    ->whereBetween('approve_date',[date("Y-".$startm."-01"),date("Y-".$m."-31")])
    ->first();
        if($action == 'getCausalLeaveBalanceAndExpenseBalance'){
           // echo date("Y-".$startm."-01");
            //echo date("Y-".$m."-31");
            // $ifExpenseLeave = LeaveApplication::select(DB::raw('IFNULL(SUM(leave_application.number_of_day), 0) as number_of_day'))
            //             ->where('employee_id',$employee_id)
            //             ->where('leave_type_id',2)
            //             ->where('status',2)
            //             ->whereBetween('approve_date',[date("Y-".$startm."-01"),date("Y-".$m."-31")])
            //             ->first();
           // $totalNumberOfDays = ($totalMonth) * $casual;
            $totalNumberOfDays = $casual;
            $data = [
               // 'totalEarnLeave' => round($totalMonth * $earnLeaveRule->day_of_earn_leave),
                'totalEarnLeave' => $casual,//$totalMonth * $casual,
                'leaveConsume' => $ifExpenseLeave->number_of_day,
              //  'currentBalance' => round($totalNumberOfDays - $ifExpenseLeave->number_of_day),
                'currentBalance' => $casual-$ifExpenseLeave->number_of_day, //$ifExpenseLeave->number_of_day,
            ];
            return $data;
        }

        $totalNumberOfDays = $casual-$ifExpenseLeave->number_of_day;//($totalMonth) * $casual;
       // return   round($totalNumberOfDays - $ifExpenseLeave->number_of_day);
        return $totalNumberOfDays;  //$totalNumberOfDays - $ifExpenseLeave->number_of_day;
    }
    
    // Calculate the quarter based on the current month
    function getCurrentQuarter() {
        // Get the current month
        $currentMonth = date('n');
    
        // Calculate the quarter based on the current month
        if ($currentMonth >= 1 && $currentMonth <= 3) {
            return 1;
        } elseif ($currentMonth >= 4 && $currentMonth <= 6) {
            return 2;
        } elseif ($currentMonth >= 7 && $currentMonth <= 9) {
            return 3;
        } else {
            return 4;
        }
    }

    public function calculateEmployeeEarnLeave($leave_type_id,$employee_id,$company_id,$action=false){

        $employeeInfo          = Employee::where('employee_id',$employee_id)->first();
        $employee_earn          = Employee_Earn::where('employee_id',$employee_id)->first();
        $joiningYearAndMonth   = explode('-',$employeeInfo->date_of_joining);
		$balance=0;
		if(isset($employee_earn->balance))
		{
		$balance=$employee_earn->balance;
		}
        $joiningYear    = $joiningYearAndMonth[0];
        $joiningMonth   = (int) $joiningYearAndMonth[1];

        $currentYear    = date("Y");
        $currentMonth   = (int) date("m");

        $totalMonth = 0;
			// for($i = 1;$i <
			// $currentMonth;$i++){
                // $totalMonth +=1;
            // }
        if($joiningYear == $currentYear){
            for($i = $joiningMonth;$i < $currentMonth;$i++){
                $totalMonth +=1;
            }
        }else{
           for($i = 1;$i <= $currentMonth-1;$i++){
               $totalMonth++;
           }
        }


        $ifExpenseLeave = LeaveApplication::select(DB::raw('IFNULL(SUM(leave_application.number_of_day), 0) as number_of_day'))
                        ->where('employee_id',$employee_id)
                        ->where('leave_type_id',$leave_type_id)
                        ->where('status',2)
                        ->whereBetween('approve_date',[date("Y-01-01"),date("Y-12-31")])
                        ->first();

        $earnLeaveRule = EarnLeaveRule::where('company_id',$company_id)->first();

        if(!isset( $earnLeaveRule))
        {
           $earn=0;
        }
        else {
            $earn=$earnLeaveRule->day_of_earn_leave;
        }
        if($action == 'getEarnLeaveBalanceAndExpenseBalance'){
            $totalNumberOfDays = ($totalMonth) * $earn;
			$totalEarn=$balance+$totalNumberOfDays;
            $data = [
               // 'totalEarnLeave' => round($totalMonth * $earnLeaveRule->day_of_earn_leave),
                'totalEarnLeave' => $totalMonth * $earn,
                'leaveConsume' => $ifExpenseLeave->number_of_day,
              //  'currentBalance' => round($totalNumberOfDays - $ifExpenseLeave->number_of_day),

                'currentBalance' => $totalEarn - $ifExpenseLeave->number_of_day,
            ];
            return $data;
        }

        $totalNumberOfDays = ($totalMonth) * $earnLeaveRule->day_of_earn_leave;
		$totalEarn=$balance+$totalNumberOfDays;
		//var_dump($totalNumberOfDays);
       // return   round($totalNumberOfDays - $ifExpenseLeave->number_of_day);
        return   round($totalEarn - $ifExpenseLeave->number_of_day);
    }
public function daysdiff($date1,$date2)
{
	$dstartsm = strtotime($date1);
				$dvalue = strtotime($date2);
			//echo $formatDate; $day1=strtotime($todate);
			//$day2=strtotime($value);
			$frmtodiff = $dvalue - $dstartsm;
			return $fromto=round($frmtodiff / (60 * 60 * 48));
			
}
public function  send()
{
	//var_dump("sss");
	
	  // Mail::send('emails.mailExample', ['name' => 'nitesh'], function ($message) use($data)
        // {
            // $message->to('nitesh.vyas@aatapaha.com', 'Nitesh')->subject('Welcome to Expertphp.in!');
        
        // });
}
}
