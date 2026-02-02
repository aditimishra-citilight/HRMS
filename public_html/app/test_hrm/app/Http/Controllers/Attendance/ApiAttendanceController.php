<?php

namespace App\Http\Controllers\Attendance;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\EmployeeAttendance;
use App\Model\LeaveType;
use App\Repositories\LeaveRepository;
use App\Model\LeaveApplication;
use App\Lib\Enumerations\LeaveStatus;
use Illuminate\Support\Facades\DB;
use App\Model\Employee;
use App\Lib\Enumerations\UserStatus;

class ApiAttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
	 
	 protected $employee,$leaveRepository,$leaveApplication;

    function __construct(
                       
                        LeaveApplication $leaveApplication,
                      Employee $employee,LeaveRepository $leaveRepository
                     )
    {
    
        $this->leaveApplication     = $leaveApplication;
     
        $this->employee             = $employee;
       
		$this->leaveRepository 		= $leaveRepository;
    }
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
     

       // try{

        // $this->validate($request,
         // [

          // 'finger_id' => 'required',
          
         // ]
        // );

        // $finger_id = $request->finger_id;
        // $in_out_time = $request->in_out_time ? $request->in_out_time : date("Y-m-d H:i:s");
        // $check = Employee::where('finger_id',$finger_id)->where('status','=',1)->count();

        // if($check <= 0){
         
            // return response()->json(['status' => 400,'message'=>'Employee Information not found or  employee not registered in payroll software']);

        // }
        // else{
            
            // $att = new EmployeeAttendance;

            // $att->finger_print_id = $finger_id;
            // $att->in_out_time = date("Y-m-d H:i:s", strtotime($in_out_time));

            // $att->save();

            // return response()->json(['status' => 202,'message'=>'Employee attendnance updated']);




        // }

       // }
       // catch(\Exception $e){
        
        // return $e;

       // }
    // }
public function summaryReportDataFormat(Request $request){
	  $employee_id = $request->employee_id;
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
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
	 
	 
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
