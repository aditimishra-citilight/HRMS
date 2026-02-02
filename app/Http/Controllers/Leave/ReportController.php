<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;

use App\Lib\Enumerations\LeaveStatus;

use App\Repositories\LeaveRepository;
use App\Repositories\CommonRepository;

use Barryvdh\DomPDF\Facade as PDF;

use App\Model\PrintHeadSetting;

use App\Model\LeaveApplication;

use Illuminate\Http\Request;

use App\Model\LeaveType;

use App\Model\Employee;

use Illuminate\Support\Facades\DB;
use App\Traits\SafeStoredProcedureTrait;


class ReportController extends Controller
{
    use SafeStoredProcedureTrait;


    protected $leaveRepository;
    protected $commonRepository;

    public function __construct(LeaveRepository $leaveRepository,CommonRepository $commonRepository){
        $this->leaveRepository = $leaveRepository;
        $this->commonRepository = $commonRepository;
    }


    public function employeeLeaveReport(Request $request){
        $employeeList = Employee::where('status',1)
       
        ->where('company_id', session('logged_session_data.company_id'))
        ->get();
        $results = [];
        // if($_POST){
        //     $results = LeaveApplication::with(['employee','leaveType','approveBy'])
        //               //  ->where('status',LeaveStatus::$APPROVE)
        //                 ->where('employee_id',$request->employee_id)
        //                 ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
        //                 ->orderBy('leave_application_id','DESC')
        //                 ->get();
        //     //var_dump($results);
        // }
        if($_POST){
            if($request->employee_id==NULL)
            {
            $results = LeaveApplication::with(['employee' => function ($query) {
                $query->select('employee_id', 'first_name', 'last_name');
            }, 'leaveType', 'approveBy'])
          // ->select('employee_id', 'first_name', 'last_name',) 
                ->where('leave_application.status','1')
                     //  ->where('employee_id',$request->employee_id)
                     ->Join('employee', 'employee.employee_id', '=','leave_application.employee_id')
                        ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
                        ->orderBy('leave_application_id','DESC')
                        ->where('number_of_day','!=',0)//change 3jul 2023
                        
                        ->where('employee.company_id', session('logged_session_data.company_id'))
                        ->get();
         //  var_dump($results);exit;
        }
        else {
            $results = LeaveApplication::with(['employee','leaveType','approveBy'])
                       // ->where('status',LeaveStatus::$APPROVE)
                        ->where('employee_id',$request->employee_id)
                        ->where('number_of_day','!=',0) //change 3jul 2023
                        ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
                        ->orderBy('leave_application_id','DESC')
                        ->get();
        }
    
    }
        return view('admin.leave.report.employeeLeaveReport',['results'=>$results,'employeeList'=>$employeeList,'employee_id'=>$request->employee_id,'from_date'=>$request->from_date,'to_date'=>$request->to_date   ]);
    }
    public function employeeLeaveReportcomoff(Request $request){
        $employeeList = Employee::where('status',1)
        ->where('company_id', session('logged_session_data.company_id'))
        ->get();
        $results = [];
        // if($_POST){
        //     $results = LeaveApplication::with(['employee','leaveType','approveBy'])
        //               //  ->where('status',LeaveStatus::$APPROVE)
        //                 ->where('employee_id',$request->employee_id)
        //                 ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
        //                 ->orderBy('leave_application_id','DESC')
        //                 ->get();
        //     //var_dump($results);
        // }
        if($_POST){
            if($request->employee_id==NULL)
            {
            $results = LeaveApplication::with(['employee','leaveType','approveBy'])
                       // ->where('status',LeaveStatus::$APPROVE)
                     //   ->where('employee_id',$request->employee_id)
                        ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
                        >where('leave_type_id',10)
                        ->orderBy('leave_application_id','DESC')
                        ->get();
          // var_dump($results);exit;
        }
        else {
            $results = LeaveApplication::with(['employee','leaveType','approveBy'])
                       // ->where('status',LeaveStatus::$APPROVE)
                        ->where('employee_id',$request->employee_id)
                        ->where('leave_type_id',10)
                        ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
                        ->orderBy('leave_application_id','DESC')
                        ->get();
        }
    
    }
        return view('admin.leave.report.employeeLeaveReport',['results'=>$results,'employeeList'=>$employeeList,'employee_id'=>$request->employee_id,'from_date'=>$request->from_date,'to_date'=>$request->to_date   ]);
    }



    public function downloadLeaveReport(Request $request){

        $employeeInfo    = Employee::with('department')->where('employee_id',$request->employee_id)->first();
        $printHead       = PrintHeadSetting::first();
        $results         = LeaveApplication::with(['employee','leaveType','approveBy'])
                            ->where('status',LeaveStatus::$APPROVE)
                            ->where('employee_id',$request->employee_id)
                            ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
                            ->orderBy('leave_application_id','DESC')
                            ->get();
        $data = [
            'results'           =>  $results,
            'form_date'         =>  dateConvertFormtoDB($request->from_date),
            'to_date'           =>  dateConvertFormtoDB($request->to_date),
            'printHead'         =>  $printHead,
            'employee_name'     =>  $employeeInfo->first_name.' '.$employeeInfo->last_name,
            'department_name'   =>  $employeeInfo->department->department_name,
        ];

        $pdf = PDF::loadView('admin.leave.report.pdf.employeeLeaveReportPdf',$data);
        $pdf->setPaper('A4', 'landscape');
        $pageName = $employeeInfo->first_name."-leave-report.pdf";
        return $pdf->download($pageName);
    }



    public function myLeaveReport(Request $request){
        $employeeList   = Employee::where('status',1)->where('employee_id',session('logged_session_data.employee_id'))->get();
        if($_POST) {
            $results = LeaveApplication::with(['employee', 'leaveType', 'approveBy'])
                        ->where('status', LeaveStatus::$APPROVE)
                        ->where('employee_id', session('logged_session_data.employee_id'))
                        ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
                        ->orderBy('leave_application_id', 'DESC')
                        ->get();
        }
        else{
            $results = LeaveApplication::with(['employee', 'leaveType', 'approveBy'])
                        ->where('status', LeaveStatus::$APPROVE)
                        ->where('employee_id', session('logged_session_data.employee_id'))
                        ->whereBetween('application_date',[date('Y-01-01'),date('Y-m-d')])
                        ->orderBy('leave_application_id', 'DESC')
                        ->get();
        }
               // var_dump($results);
       return view('admin.leave.report.myLeaveReport',['results'=>$results,'employeeList'=>$employeeList,'from_date'=>$request->from_date,'to_date'=>$request->to_date]);
    }





    public function downloadMyLeaveReport(Request $request){

        $employeeInfo    = Employee::with('department')->where('employee_id',session('logged_session_data.employee_id'))->first();
        $printHead       = PrintHeadSetting::first();
        $results         = LeaveApplication::with(['employee','leaveType','approveBy'])
                            ->where('status',LeaveStatus::$APPROVE)
                            ->where('employee_id',session('logged_session_data.employee_id'))
                            ->whereBetween('application_date',[dateConvertFormtoDB($request->from_date),dateConvertFormtoDB($request->to_date)])
                            ->orderBy('leave_application_id','DESC')
                            ->get();
        $data = [
            'results'           =>  $results,
            'form_date'         =>  dateConvertFormtoDB($request->from_date),
            'to_date'           =>  dateConvertFormtoDB($request->to_date),
            'printHead'         =>  $printHead,
            'employee_name'     =>  $employeeInfo->first_name.' '.$employeeInfo->last_name,
            'department_name'   =>  $employeeInfo->department->department_name,
        ];

        $pdf = PDF::loadView('admin.leave.report.pdf.myLeaveReportPdf',$data);
        $pdf->setPaper('A4', 'landscape');
        $pageName = "my-leave-report.pdf";
        return $pdf->download($pageName);
    }



    public function summaryReport(Request $request){
		//var_dump(session('logged_session_data.role_id'));
 if(session('logged_session_data.role_id') != 1 ){
		if(session('logged_session_data.role_id') == 13 || session('logged_session_data.role_id') == 15) {
	 $result=[];
	  $employeeList   = Employee::where('status',1)                   
       ->where('company_id', session('logged_session_data.company_id'))
      ->get();
        if($_POST){
            $result  = $this->summaryReportDataFormat($request->employee_id);
        }
		
        $data =[
            'results'           =>  $result,
            'employeeList'      =>  $employeeList,
            'from_date'         =>  $request->from_date,
            'to_date'           =>  $request->to_date,
            'employee_id'       =>  $request->employee_id,
        ];
			 
			  
		}
		else {
        $employeeList   = Employee::where('status',1)->where('employee_id',session('logged_session_data.employee_id'))->get();
        $result=[];
		 if($_POST){
            $result  = $this->summaryReportDataFormat($request->employee_id);
        }
		else {
         $result  = $this->summaryReportDataFormat(session('logged_session_data.employee_id'));
		}
			  $data =[
            'results'           =>  $result,
            'employeeList'      =>  $employeeList,
            'from_date'         =>  $request->from_date,
            'to_date'           =>  $request->to_date,
            'employee_id'       =>  session('logged_session_data.employee_id'),
        ];
		}
 }

		else 
		{
			 $result=[];
	  $employeeList   = Employee::where('status',1)                    
      ->where('company_id', session('logged_session_data.company_id'))
      ->get();
        if($_POST){
            $result  = $this->summaryReportDataFormat($request->employee_id);
        }
		
        $data =[
            'results'           =>  $result,
            'employeeList'      =>  $employeeList,
            'from_date'         =>  $request->from_date,
            'to_date'           =>  $request->to_date,
            'employee_id'       =>  $request->employee_id,
        ];
			
		}
        return view('admin.leave.report.summaryReport',$data);
    }


    public function summaryReportDataFormat($employee_id){
        $leaveTypes     = LeaveType::where('company_id', session('logged_session_data.company_id'))->get();
        //var_dump($leaveTypes);exit;
        $leaveTypelist      = $this->commonRepository->leaveTypeLists(session('logged_session_data.company_id'));
        
        //var_dump(json_encode($leaveType ));exit;
        //$leaveTypelist   =json_decode(json_encode($leaveType));
        $employeeTotalLeaveDetails  = LeaveApplication::select('leave_application.*',DB::raw('SUM(leave_application.number_of_day) as leaveConsume'))
                                        ->where('employee_id',$employee_id)
                                        ->groupBy('leave_application.leave_type_id')
										->whereBetween('approve_date',[date("Y-01-01"),date("Y-12-31")])
                                        ->get()->toArray();
        $arrayFormat = [];
        foreach ($leaveTypelist as $value){
         //   var_dump($value);exit;
			if($value->leave_type_id ==1 || $value->leave_type_id ==2 || $value->leave_type_id ==3  || $value->leave_type_id ==6 || $value->leave_type_id ==7 || $value->leave_type_id ==8 || $value->leave_type_id ==10 )
			{
            if($value->leave_type_id == 1){
                $action = "getEarnLeaveBalanceAndExpenseBalance";
                $getNumberOfEarnLeave       = $this->leaveRepository->calculateEmployeeEarnLeave($value->leave_type_id,$employee_id,session('logged_session_data.company_id'),$action);
                $Employeearn=$this->leaveRepository->Employeearn($employee_id);
                $temp['num_of_day']         = $getNumberOfEarnLeave['totalEarnLeave'];
                $temp['leave_consume']      = $getNumberOfEarnLeave['leaveConsume'];
                $temp['current_balance']    = $getNumberOfEarnLeave['currentBalance'];
                $temp['Employeearn'] =$Employeearn;

            }
			else if($value->leave_type_id == 2){
                $action = "getCausalLeaveBalanceAndExpenseBalance";
                $getNumberOfEarnLeave       = $this->leaveRepository->calculateEmployeeCausalLeave($value->leave_type_id,$employee_id,session('logged_session_data.company_id'),$action);
                $temp['num_of_day']         = $getNumberOfEarnLeave['totalEarnLeave'];
                $temp['leave_consume']      = $getNumberOfEarnLeave['leaveConsume'];
                $temp['current_balance']    = $getNumberOfEarnLeave['currentBalance'];

            }
			else if($value->leave_type_id == 10){
           $leaveTypec = DB::select("SELECT sum(`credit`) as totalleave FROM `compoff` WHERE employee_id='$employee_id'  and  `to_date` >= DATE_ADD(from_date, INTERVAL 90 DAY)");
           $leaveType = DB::select("SELECT sum(`credit`) as totalleave FROM `compoff` WHERE employee_id='$employee_id'  and  `to_date` >= CURDATE() ");
        //   SELECT sum(`credit`) as totalleave FROM `compoff` WHERE employee_id='65'  and  `to_date` >= CURDATE() 
            $leaveBalance = $this->safeCallStoredProcedureRaw('call SP_calculateEmployeeLeaveBalance(' . $employee_id . ',10)');
			$temp['num_of_day']         =  $leaveTypec[0]->totalleave; 
            $temp['current_balance']    = isset($leaveType[0]->totalleave)?$leaveType[0]->totalleave:" 0 (Till Date)";
            $current    				= $leaveType[0]->totalleave;
			$temp['leave_consume']      =  $leaveTypec[0]->totalleave-$current ;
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

    public function summaryReportDataall(){
        $employeeList   = Employee::where('status',1)
        ->where('company_id',session('logged_session_data.company_id'))
        ->get();
        $response=[];
        foreach ($employeeList as $employeevalue){
            $action = "getEarnLeaveBalanceAndExpenseBalance";
            $getNumberOfEarnLeave       = $this->leaveRepository->calculateEmployeeEarnLeave(1,$employeevalue->employee_id,session('logged_session_data.company_id'),$action);
            $Employeearn=$this->leaveRepository->Employeearn($employeevalue->employee_id);
            $temp['Earn_balance']    = $getNumberOfEarnLeave['currentBalance'];
            $action1 = "getCausalLeaveBalanceAndExpenseBalance";
            $getNumberOfCausalLeave       = $this->leaveRepository->calculateEmployeeCausalLeave(2,$employeevalue->employee_id,session('logged_session_data.company_id'),$action1);
            $temp['Causal_balance']    = $getNumberOfCausalLeave['currentBalance'];
            $leaveType = DB::select("SELECT sum(`credit`) as totalleave FROM `compoff` WHERE employee_id='$employeevalue->employee_id'  and  `to_date` >= CURDATE() ");
            $temp['Compoff_balance']    = isset($leaveType[0]->totalleave)?$leaveType[0]->totalleave." (Till Date)":"0 (Till Date)";
           
            $employeeTotalLeaveDetails  = LeaveApplication::select('leave_application.*',DB::raw('SUM(leave_application.number_of_day) as leaveConsume'))
                                        ->where('employee_id',$employeevalue->employee_id)
                                        ->groupBy('leave_application.leave_type_id')
										->whereBetween('approve_date',[date("Y-01-01"),date("Y-12-31")])
                                        ->get()->toArray();

                                       
                                        $a = array_search(3, array_column($employeeTotalLeaveDetails, 'leave_type_id'));
                                        if(gettype($a) == 'integer'){
                                            $temp['sickbalance']    = 6 - $employeeTotalLeaveDetails[$a]['leaveConsume'];
                                        }else{
                                            $temp['sickbalance']     =  6;
                                        }     
                                        
                  $temp['name']=  $employeevalue->first_name." ".$employeevalue->last_name;                     
          //  var_dump( $temp);
            $response[]=$temp;
        }
        
       // var_dump(($response ));
        //$leaveTypelist   =json_decode(json_encode($leaveType));
    //     $response=array();
    //     foreach ($employeeList as $employeevalue){
    //         $response[]=array('leave'=> $this->summaryReportDataFormat($employeevalue->employee_id),
    //         'name'=>$employeevalue->first_name
        
    //     );
    //  }
 
   
    // return response()->json(['data' => $dataArray]); 

   return view('admin.leave.report.LeaveBalanceall',['response' => $response]);
    }



    public function downloadSummaryReport(Request $request){

        $employeeInfo    = Employee::with('department')->where('employee_id',$request->employee_id)->first();
        $printHead       = PrintHeadSetting::first();

        $result  = $this->summaryReportDataFormat($request->employee_id);
        $data = [
            'results'           =>  $result,
            'form_date'         =>  dateConvertFormtoDB($request->from_date),
            'to_date'           =>  dateConvertFormtoDB($request->to_date),
            'printHead'         =>  $printHead,
            'employee_name'     =>  $employeeInfo->first_name.' '.$employeeInfo->last_name,
            'department_name'   =>  $employeeInfo->department->department_name,
        ];


        $pdf = PDF::loadView('admin.leave.report.pdf.summaryReportPdf',$data);
        $pdf->setPaper('A4', 'landscape');
        $pageName = $employeeInfo->first_name."-leave-summary-report.pdf";
        return $pdf->download($pageName);
    }




}
