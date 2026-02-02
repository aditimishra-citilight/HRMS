<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Requests\WorkShiftRequest;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Model\WorkShift;
use App\Model\Employee;
use App\Model\Employee_Weekoff;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;


class WeeklyOffController extends Controller
{
    public function index(){

        $results = Employee_Weekoff::where('company_id', session('logged_session_data.company_id'))
        ->get();
        return view('admin.attendance.weekoff.index',['results' => $results]);
    }
    public function edit($id){
        $editModeData   = Employee_Weekoff::findOrFail($id);
        $shift = DB::table('week')
        ->selectRaw('*')
        ->get();
        $employeeList = Employee::where('status',1)
        ->where('company_id', session('logged_session_data.company_id'))
        ->get();
        return view('admin.attendance.weekoff.weekoff',['editModeData' => $editModeData,'shifts' => $shift,'employeeList'=>$employeeList]);
    }

    public function create(){
        $shift = DB::table('week')
    ->selectRaw('*')
    ->get();
    $employeeList = Employee::where('status',1)
    ->where('company_id', session('logged_session_data.company_id'))
    ->get();
  //  var_dump($shift );exit;
        return view('admin.attendance.weekoff.weekoff',['shifts' => $shift,'employeeList'=>$employeeList]);
    }
    public function store(REQUEST $request){
        $input = $request->all();
        $employee_id=$input['employee_id'];
        $weekoff_name=$input['weekoff_name'];
        $weekoff_day=$input['weekoff_day'];
        $input['employee_id']=implode(",",$employee_id);
        $input['weekoff_day']=implode(",",$weekoff_day);
        $input['start_date']=dateConvertFormtoDB( $input['start_date']);
        $input['end_date']=dateConvertFormtoDB( $input['end_date']);
        $input['company_id']=session('logged_session_data.company_id');
       // var_dump($weekoff_day);exit;
        try{
            Employee_Weekoff::create($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
            var_dump($e);
        }
        if($bug==0){
            return redirect('weekly')->with('success', 'Weekly off successfully saved.');
        }else {
            return redirect('weekly/create')->with('error', 'Something Error Found !, Please try again.');
        }
    }

    public function update(Request $request,$id) {

        $data               = Employee_Weekoff::findOrFail($id);
        $input              = $request->all();
        $employee_id=$input['employee_id'];
        $weekoff_name=$input['weekoff_name'];
        $weekoff_day=$input['weekoff_day'];
        $input['employee_id']=implode(",",$employee_id);
        $input['weekoff_day']=implode(",",$weekoff_day);
        $input['start_date']=dateConvertFormtoDB( $input['start_date']);
        $input['end_date']=dateConvertFormtoDB( $input['end_date']);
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
            return redirect('weekly')->with('success', 'Weekly off successfully Updated.');
        }else {
            return redirect('weekly/create')->with('error', 'Something Error Found !, Please try again.');
        }
    }
    
}