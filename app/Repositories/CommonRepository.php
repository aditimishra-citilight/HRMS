<?php

namespace App\Repositories;

use App\Model\PerformanceCategory;

use Illuminate\Support\Facades\DB;

use App\Model\TrainingType;

use App\Model\WorkShift;

use App\Model\PayGrade;

use App\Model\Employee;
use App\Model\CompanyMaster;

use App\Model\Role;
use Illuminate\Support\Facades\Response;


class CommonRepository
{

    public function roleList(){
        $results = Role::get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->role_id] = $value->role_name;
        }
        return $options ;
    }


    public function userList(){
        $results = DB::table('user')->where('status',1)->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->user_id] = $value->user_name;
        }
        return $options ;
    }


    public function departmentList(){
        $results = DB::table('department')->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->department_id] = $value->department_name;
        }
        return $options ;
    }


    public function designationList(){
        $results = DB::table('designation')->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->designation_id] = $value->designation_name;
        }
        return $options ;
    }


    public function branchList(){
        $results = DB::table('branch')->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->branch_id] = $value->branch_name;
        }
        return $options ;
    }


    public function supervisorList(){
        $results = DB::table('employee')->where('status',1)->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->employee_id] = $value->first_name.' '.$value->last_name;
        }
        return $options ;
    }


    public function holidayList($company_id){
        $results = DB::table('holiday')->where('company_id',$company_id)->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->holiday_id] = $value->holiday_name;
        }
        return $options ;
    }


    public function weekList(){
        $results = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'];
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value] = $value;
        }
        return $options ;
    }


    public function leaveTypeList($company_id){
        $results = DB::table('leave_type')->where('company_id',$company_id)->get();
        $cmymaster = CompanyMaster::where('company_id',$company_id)->first();
     // var_dump($cmymaster->earnleave_config);exit;
        
        $options = [''=>'---- Please select ----'];
      
        if($cmymaster->earnleave_config=="1")
        {
            $options ["1"] = "Earn Leave";
            
        }
          if($cmymaster->casualleave_config=="1")
        {
            $options ["2"] = "Causal Leave";
        }
         if($cmymaster->comoff_config=="1")
        {
            $options ["10"] = "Compoff Leave";
        }
     
        foreach ($results as $key => $value) {
			if($value->leave_type_id!=4 && $value->leave_type_id!=8)
			{
				
            $options [$value->leave_type_id] = $value->leave_type_name;
			}
        }
        return $options ;
    }

    public function leaveTypeLists($company_id){
        $result1 = DB::table('leave_type')
        ->where('company_id',0)->get();
        $result2 = DB::table('leave_type')
        ->where('company_id',$company_id)->get();
        $array = array_merge($result1->toArray(), $result2->toArray());

       // var_dump($array   );exit;
        // $options ["1"] = "Earn Leave";
        // $options ["2"] = "Causal Leave";
        // $options ["10"] = "Compoff Leave";
        // foreach ($results as $key => $value) {
		// 	if($value->leave_type_id!=4 && $value->leave_type_id!=8)
		// 	{
				
        //     $options [$value->leave_type_id] = $value->leave_type_name;
		// 	}
        // }
        return $array ;
    }

    


    
	 public function DayList(){
        $results = DB::table('day')->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->id] = $value->name;
        }
        return $options ;
		}
		
		public function workShiftList(){
        $results = WorkShift::get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->work_shift_id] = $value->work_shift_name;
        }
        return $options ;
    }


    public function employeeList(){
        $results = Employee::where('status',1)->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->employee_id] = $value->first_name.' '.$value->last_name;
        }
        return $options ;
    }
    public function employeeLists($company_id){
        $results = Employee::where('status',1)->where('company_id',$company_id)->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->employee_id] = $value->first_name.' '.$value->last_name;
        }
        return $options ;
    }

    public function performanceCategoryList(){
        $results = PerformanceCategory::all();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->performance_category_id] = $value->performance_category_name;
        }
        return $options ;
    }

    public function getEmployeeInfo($id){
        return  Employee::where('user_id',$id)->first();
    }


    public function getEmployeeDetails($id){
        return  Employee::where('employee_id',$id)->first();
    }
     public function getEmployeeDetailsbyfinger_id($id){
        return  Employee::where('finger_id',$id)->first();
    }

    public function trainingTypeList(){
        $results = TrainingType::where('status',1)->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->training_type_id] = $value->training_type_name;
        }
        return $options ;
    }
    public function trainingTypeLists($company_id){
        $results = TrainingType::where('status',1)->where('company_id',$company_id)->get();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->training_type_id] = $value->training_type_name;
        }
        return $options ;
    }

    public function payGradeList(){
        $results = PayGrade::all();
        $options = [''=>'---- Please select ----'];
        foreach ($results as $key => $value) {
            $options [$value->pay_grade_id] = $value->pay_grade_name;
        }
        return $options ;
    }

}
