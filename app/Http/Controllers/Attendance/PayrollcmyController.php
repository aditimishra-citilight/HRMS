<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Requests\WorkShiftRequest;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Model\WorkShift;
use App\Model\Employee;
use App\Model\EmployeePayroll;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;


class PayrollcmyController extends Controller
{
    public function index(){

        $results = EmployeePayroll::where('company_id', session('logged_session_data.company_id'))
        ->get();
        return view('admin.attendance.payrollCmy.index',['results' => $results]);
    }
    public function edit($id){
        $editModeData   = EmployeePayroll::findOrFail($id);
        $shift = DB::table('week')
        ->selectRaw('*')
        ->get();
        $employeeList = Employee::where('status',1)
        ->where('company_id', session('logged_session_data.company_id'))
        ->get();
        return view('admin.attendance.payrollCmy.payrollcmy',['editModeData' => $editModeData,'shifts' => $shift,'employeeList'=>$employeeList]);
    }

    public function create(){
        $shift = DB::table('week')
    ->selectRaw('*')
    ->get();
    $employeeList = Employee::where('status',1)
    ->where('company_id', session('logged_session_data.company_id'))
    ->get();
  //  var_dump($shift );exit;
        return view('admin.attendance.payrollCmy.payrollcmy',['shifts' => $shift,'employeeList'=>$employeeList]);
    }
    public function store(REQUEST $request){
        $input = $request->all();
        $employee_id=$input['employee_id'];
        $payroll_name=$input['payroll_name'];
        $input['employee_id']=implode(",",$employee_id);
        $input['company_id']=session('logged_session_data.company_id');
       // var_dump($weekoff_day);exit;
        try{
            EmployeePayroll::create($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
            var_dump($e);
        }
        if($bug==0){
            return redirect('payroll')->with('success', 'Payroll successfully saved.');
        }else {
            return redirect('payroll/create')->with('error', 'Something Error Found !, Please try again.');
        }
    }

    public function update(Request $request,$id) {

        $data               = EmployeePayroll::findOrFail($id);
        $input              = $request->all();
        $employee_id=$input['employee_id'];
        $payroll_name=$input['payroll_name'];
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
            return redirect('payroll')->with('success', 'Payroll successfully Updated.');
        }else {
            return redirect('payroll/create')->with('error', 'Something Error Found !, Please try again.');
        }
    }
    
}