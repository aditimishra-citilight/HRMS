<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;

use App\Model\Employee_Earn;
use App\Repositories\LeaveRepository;
use Illuminate\Http\Request;
use App\Model\Employee;

class EmployeewiseEarnLeaveController extends Controller
{

    protected $leaveRepository;

    public function __construct(LeaveRepository $leaveRepository){
        $this->leaveRepository = $leaveRepository;
    }
   public function index(){
       $employeeList = Employee::where('status',1)->get();
        $results = [];
      
        return view('admin.leave.setup.employeewiseearnleave',['employeeList'=>$employeeList]);
    }
   

	public function getdays(Request $request){
        $category_id = $request->id;
        $data = $this->leaveRepository->Employeearn($category_id);
       return $data;
    }

   // public function updateEarnLeaveConfigure(Request $request){
       // $input   = $request->all();
       // $data = EarnLeaveRule::findOrFail($request->earn_leave_rule_id);

       // try{
           // $data->update($input);
           // $bug = 0;
       // }
       // catch(\Exception $e){
           // $bug = $e->errorInfo[1];
       // }

       // if($bug==0){
           // return "success";
       // }else {
           // return "error";
       // }
   // }



}
