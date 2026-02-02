<?php

namespace App\Http\Controllers\Payroll;

use App\Repositories\PayrollRepository;

use App\Model\SalaryDetailsToAllowance;

use App\Lib\Enumerations\LeaveStatus;

use App\Model\CompanyAddressSetting;

use App\Model\SalaryDetailsToLeave;

use App\Model\SalaryDetailsToDeduction;

use App\Repositories\CommonRepository;

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;

use Barryvdh\DomPDF\Facade as PDF;

use Illuminate\Support\Facades\DB;

use App\Model\LeaveApplication;

use App\Model\PrintHeadSetting;

use Illuminate\Http\Request;

use App\Model\SalaryDetails;
use App\Model\SalaryDetailSave;
use App\Model\Designation;

use App\Model\Employee;

use Carbon\Carbon;


class GenerateSalarySheet extends Controller
{

    protected $commonRepository;
    protected $payrollRepository;

    public function __construct(CommonRepository $commonRepository,PayrollRepository $payrollRepository){
        $this->commonRepository     = $commonRepository;
        $this->payrollRepository    = $payrollRepository;
    }


    public function index(Request $request){
        $results = SalaryDetails::with(['employee' => function($query){
            $query->with(['department','payGrade','hourlySalaries']);
        }])->orderBy('salary_details_id','DESC')->paginate(10);
        if (request()->ajax()) {

            $results = SalaryDetails::with(['employee' => function ($query) {
                $query->with(['department', 'payGrade', 'hourlySalaries']);
            }])->orderBy('salary_details_id', 'DESC');

            if($request->monthField !=''){
                $results->where('month_of_salary',$request->monthField);
            }

            if($request->status !=''){
                $results->where('status',$request->status);
            }

            $results = $results->paginate(10);

            return   View('admin.payroll.salarySheet.pagination', compact('results'))->render();
        }
        $departmentList = $this->commonRepository->departmentList();
        return view('admin.payroll.salarySheet.salaryDetails',['results' =>$results,'departmentList'=>$departmentList]);
    }



    public function monthSalary(Request $request){
        $results = SalaryDetails::with(['employee'=>function($query){
            $query->with('payGrade');
        }])->where('month_of_salary', $request->month)->get();

        return view('admin.payroll.salarySheet.salaryDetails',['results' =>$results]);
    }



    public function create() {
        $employeeList = $this->commonRepository->employeeList();
        return view('admin.payroll.salarySheet.generateSalarySheet',['employeeList' =>$employeeList]);
    }

   public function setupsalary(Request $request) {
          $employeeList   = Employee::where('status',1)->where('company_id',session('logged_session_data.company_id'))->get();
		 $results = [];
		 $data;
	//	$employeeDetails = Employee::with('payGrade','hourlySalaries','department','designation')->where('employee_id',$request->employee_id)->first();
		$employeeDetails = Employee::with('payGrade','hourlySalaries','department','designation')->where('employee_id',$request->employee_id)->first();
		$emp_id=$request->employee_id;
        if($_POST){
            $results = DB::select("select  sp.*,d.designation_name FROM `salary_page` sp  left join designation as d on d.designation_id=sp.`designation` WHERE sp.employee_id=$emp_id");
            //          var_dump($results);  
			 $data = [
                'employeeList'          => $employeeList,
                'employeeDetails'       => $employeeDetails,
				'employee_id'       	=> $emp_id,
               
            ];
			
      return view('admin.payroll.salarySheet.configsalary',$data,['results'=>$results,'empid'=>$emp_id]);
    }
	else {
		 return view('admin.payroll.salarySheet.configsalary',['employeeList' =>$employeeList,'employee_id'=>$emp_id]);
	}
	
	 
   }
	  public function setupsalaryindex() {
        $employeeList = $this->commonRepository->employeeList();
        return view('admin.payroll.salarySheet.configsalary',['employeeList' =>$employeeList]);
    }
    public function EmployeeSalarypage(Request $request){

        // $query =  DB::select("SELECT temp.* FROM (
                    // SELECT DATE_FORMAT(date,'%Y-%m') AS yearAndMonth,view_employee_in_out_data.finger_print_id,employee.employee_id FROM view_employee_in_out_data 
                    // JOIN employee ON employee.finger_id = view_employee_in_out_data.finger_print_id
                    // ) AS temp WHERE yearAndMonth='$request->month' AND employee_id = $request->employee_id");

       
            // return redirect('generateSalarySheet/create')->with('error', 'No attendance found.');
        
		$emp_id=$request->employee_id;
		$id=$request->id;
				$salarypage;
		if($id==0)
		{
			$salarypage = DB::select("select * from salary_page WHERE employee_id=$emp_id");
		}
			else {
				$salarypage = DB::select("select * from salary_page WHERE employee_id=$emp_id and salary_details_id=$id");
			}

			
        
         //$salarylist =  $this->payrollRepository->getSalaryDetailSave($request->employee_id);
		 //var_dump($salarylist);exit;
         
		$employeeList    = $this->commonRepository->employeeLists(session('logged_session_data.company_id'));
        $designationList    = Designation::get();
		$employeeList    = $this->commonRepository->employeeLists(session('logged_session_data.company_id'));
        $employeeDetails = Employee::with('payGrade','hourlySalaries','department','designation')->where('employee_id',$request->employee_id)->first();
		$queryResult;
      if($id!=0)
	  {
           // $employeeHourlySalary = $this->payrollRepository->getEmployeeHourlySalary($request->employee_id, $request->month,$employeeDetails->hourlySalaries->hourly_rate);
		    $queryResult = SalaryDetailSave::where('employee_id',$request->employee_id)
									->where('salary_details_id',$request->id)->count();
	  }
	  else {
		    $queryResult = SalaryDetailSave::where('employee_id',$request->employee_id)->count();
	  }
	   if($id==0)
	  {
 // if($queryResult <= 0){
            $data = [
                'employeeList'          => $employeeList,
                'employeeDetails'       => $employeeDetails,
				'designationList'   	=> $designationList,
				
               
            ];
			
        
        return view('admin.payroll.salarySheet.salarypage',$data);
	}
	else {
		 $data = [
                'employeeList'          => $employeeList,
                'employeeDetails'       => $employeeDetails,
				'designationList'   	=> $designationList,
       
            ];
			//var_dump(['salarypage'=>$salarypage]);
		return view('admin.payroll.salarySheet.salaryeditpage',$data,['salarypage'=>$salarypage[0]]);
	}
        //return view('admin.payroll.salarySheet.salarypage',$employeeList);
    }

  

    public function calculateEmployeeSalary(Request $request){

        $query =  DB::select("SELECT temp.* FROM (
                    SELECT DATE_FORMAT(date,'%Y-%m') AS yearAndMonth,view_employee_in_out_data.finger_print_id,employee.employee_id FROM view_employee_in_out_data 
                    JOIN employee ON employee.finger_id = view_employee_in_out_data.finger_print_id
                    ) AS temp WHERE yearAndMonth='$request->month' AND employee_id = $request->employee_id");

        if(count($query) <= 0){
            return redirect('generateSalarySheet/create')->with('error', 'No attendance found.');
        }

         $queryResult = SalaryDetails::where('employee_id',$request->employee_id)->where('month_of_salary',$request->month)->count();
         if($queryResult > 0){
             return redirect('generateSalarySheet')->with('error', 'Salary already generated for this month.');
         }

        $employeeList    = $this->commonRepository->employeeList();
        $employeeDetails = Employee::with('payGrade','hourlySalaries','department','designation')->where('employee_id',$request->employee_id)->first();
        if($employeeDetails->pay_grade_id !=0) {
            $employeeAllInfo = [];
            $allowance = [];
            $deduction = [];
            $tax = 0;

            $from_date = $request->month."-01" ;
            $to_date = date('Y-m-t',strtotime($from_date));

            $leaveRecord =  LeaveApplication::select('leave_type.leave_type_id','leave_type_name','number_of_day','application_from_date','application_to_date')
                             ->join('leave_type', 'leave_type.leave_type_id','leave_application.leave_type_id')
                            ->where('status',LeaveStatus::$APPROVE)
                            ->where('application_from_date','>=',$from_date)
                            ->where('application_to_date','<=',$to_date)
                            ->where('employee_id',$request->employee_id)
                            ->get();

            $monthAndYear    = explode('-',$request->month);
            $start_year          = $monthAndYear[0].'-01';
            $end_year            = $monthAndYear[0].'-12';

            $financialYearTax = SalaryDetails::select(DB::raw('SUM(tax) as totalTax'))
                            ->where('status',1)
                            ->where('employee_id',$request->employee_id)
                            ->whereBetween('month_of_salary',[$start_year,$end_year])
                            ->first();

            $allowance = $this->payrollRepository->calculateEmployeeAllowance($employeeDetails->payGrade->basic_salary, $employeeDetails->pay_grade_id);

            $deduction = $this->payrollRepository->calculateEmployeeDeduction($employeeDetails->payGrade->basic_salary, $employeeDetails->pay_grade_id);
            $tax = $this->payrollRepository->calculateEmployeeTax(
                $employeeDetails->payGrade->gross_salary,
                $employeeDetails->payGrade->basic_salary,
                $employeeDetails->date_of_birth,
                $employeeDetails->gender,
                $employeeDetails->pay_grade_id
            );
            $employeeAllInfo = $this->payrollRepository->getEmployeeOtmAbsLvLtAndWokDays(
                $request->employee_id, $request->month,
                $employeeDetails->payGrade->overtime_rate,
                $employeeDetails->payGrade->basic_salary
            );

            $data = [
                'employeeList'      => $employeeList,
                'allowances'        => $allowance,
                'deductions'        => $deduction,
                'tax'               => $tax['monthlyTax'],
                'taxAbleSalary'     => $tax['taxAbleSalary'],
                'employee_id'       => $request->employee_id,
                'month'             => $request->month,
                'employeeAllInfo'   => $employeeAllInfo,
                'employeeDetails'   => $employeeDetails,
                'leaveRecords'      => $leaveRecord,
                'financialYearTax'  => $financialYearTax,
                'employeeGrossSalary'  => $employeeDetails->payGrade->gross_salary,
            ];
        }else{
            $employeeHourlySalary = $this->payrollRepository->getEmployeeHourlySalary($request->employee_id, $request->month,$employeeDetails->hourlySalaries->hourly_rate);

            $data = [
                'employeeList'          => $employeeList,
                'hourly_rate'           => $employeeDetails->hourlySalaries->hourly_rate,
                'employee_id'           => $request->employee_id,
                'month'                 => $request->month,
                'totalWorkingHour'      => $employeeHourlySalary['totalWorkingHour'],
                'totalSalary'           => $employeeHourlySalary['totalSalary'],
                'employeeDetails'       => $employeeDetails,

            ];

            return view('admin.payroll.salarySheet.generateHourlySalarySheet',$data);
        }
        return view('admin.payroll.salarySheet.generateSalarySheet',$data);
    }



    public function store(Request $request){
        $input = $request->all();
        $input['created_by']  =  Auth::user()->user_id;
        $input['updated_by']  =  Auth::user()->user_id;


        try{
            DB::beginTransaction();

                $parentData = SalaryDetails::create($input);
                $employeeSalaryDetailsToAllowance  = $this->makeEmployeeSalaryDetailsToAllowanceDataFormat($request->all(),$parentData->salary_details_id);

                if(count($employeeSalaryDetailsToAllowance) > 0) {
                    SalaryDetailsToAllowance::insert($employeeSalaryDetailsToAllowance);
                }

                $employeeSalaryDetailsToDeduction  = $this->makeEmployeeSalaryDetailsToDeductionDataFormat($request->all(),$parentData->salary_details_id);
                if(count($employeeSalaryDetailsToDeduction) > 0) {
                    SalaryDetailsToDeduction::insert($employeeSalaryDetailsToDeduction);
                }

                $employeeSalaryDetailsToLeave  = $this->makeEmployeeSalaryDetailsToLeaveDataFormat($request->all(),$parentData->salary_details_id);
                if(count($employeeSalaryDetailsToLeave) > 0) {
                    SalaryDetailsToLeave::insert($employeeSalaryDetailsToLeave);
                }

            DB::commit();
            $bug = 0;
        }
        catch(\Exception $e){
            DB::rollback();
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            return redirect('generateSalarySheet')->with('success', 'Salary Generate successfully.');
        }else {
            return redirect('generateSalarySheet')->with('error', 'Something Error Found !, Please try again.');
        }

    }
	  public function salaryupdate(Request $request) {
			$input = $request->all();
		  $id = $request->employee_id;
		  $data = SalaryDetailSave::FindOrFail($id);
       // 
		$input = $request->all();
        $input['created_by']  =  Auth::user()->user_id;
        $input['updated_by']  =  Auth::user()->user_id;

        try{
            $data->update($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }
	  }
 public function salarystore(Request $request){
	   $input = $request->all();
        $input['created_by']  =  Auth::user()->user_id;
        $input['updated_by']  =  Auth::user()->user_id;
		  $input['from_date']=dateConvertFormtoDB($request->from_date);
		//  var_dump("to:".$request->to_date);
		  if($request->to_date!="")
		  {
		  $input['to_date']=dateConvertFormtoDB($request->to_date);
		  }
		//echo $request->id; exit;
        $queryResult = SalaryDetailSave::where('employee_id',$request->employee_id)->count();
//  if($queryResult <= 0){
  if($request->id==0){

		
 
       // $employeeDataFormat  = $this->employeeRepositories->makeEmployeePersonalInformationDataFormat($request->all());
      

        try{
			
            DB::beginTransaction();
	//var_dump($input);
                $parentData = SalaryDetailSave::create($input);
				
			
                // $employeeSalaryDetailsToAllowance  = $this->makeEmployeeSalaryDetailsToAllowanceDataFormat($request->all(),$parentData->salary_details_id);

                // if(count($employeeSalaryDetailsToAllowance) > 0) {
                    // SalaryDetailsToAllowance::insert($employeeSalaryDetailsToAllowance);
                // }

                // $employeeSalaryDetailsToDeduction  = $this->makeEmployeeSalaryDetailsToDeductionDataFormat($request->all(),$parentData->salary_details_id);
                // if(count($employeeSalaryDetailsToDeduction) > 0) {
                    // SalaryDetailsToDeduction::insert($employeeSalaryDetailsToDeduction);
                // }

                // $employeeSalaryDetailsToLeave  = $this->makeEmployeeSalaryDetailsToLeaveDataFormat($request->all(),$parentData->salary_details_id);
                // if(count($employeeSalaryDetailsToLeave) > 0) {
                    // SalaryDetailsToLeave::insert($employeeSalaryDetailsToLeave);
                // }

            DB::commit();
            $bug = 0;
			
		}
        
        catch(\Exception $e){
            DB::rollback();
            $bug = $e->errorInfo[1];
			var_dump($bug);
			
        }
  }
  else {
	   $id = $request->employee_id;
	   $salary_details_id = $request->id;
		 $data['basic_salary']=$request->basic_salary;
		 $data['Conveyance']=$request->Conveyance;
		 $data['education_allowance']=$request->education_allowance;
		 $data['special_allowance']=$request->special_allowance;
		 $data['car_Maintenance_allowance']=$request->car_Maintenance_allowance;
		 $data['hra']=$request->hra;
		 $data['uniform_allowance']=$request->uniform_allowance;
		 $data['medical_allowance']=$request->medical_allowance;
		 $data['mobile_internet_allowance']=$request->mobile_internet_allowance;
		 $data['bonus']=$request->bonus;
		 $data['provident_fund']=$request->provident_fund;
		 $data['esic']=$request->esic;
		 $data['labour_welfare_fund']=$request->labour_welfare_fund;
		 $data['provident_fund_d']=$request->provident_fund_d;
		 $data['esic_d']=$request->esic_d;
		 $data['labour_welfare_fund_d']=$request->labour_welfare_fund_d;
		 $data['total_allowance']=$request->total_allowance;
		 $data['total_deduction']=$request->total_deduction;
		 $data['ctc']=$request->ctc;
		 $data['net_pay']=$request->net_pay;
		 $data['from_date']=dateConvertFormtoDB($request->from_date);
		 $data['to_date']=dateConvertFormtoDB($request->to_date);
		 $data['designation']=$request->designation;
	  // $data = SalaryDetailSave::FindOrFail($id);
	   try{
		   //echo $salary_details_id ;
          $query= SalaryDetailSave::where('salary_details_id', $salary_details_id)->update($data);
		 //  echo $query;exit;
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
			  
        }
  }

        if($bug==0){
            return redirect('generateSalarySheet/setupsalary')->with('success', 'Salary Setup successfully.');
        }else {
          return redirect('generateSalarySheet/setupsalary')->with('error', 'Something Error Found !, Please try again.');
        }
  }
 
    public function makeEmployeeSalaryDetailsToAllowanceDataFormat($data,$salary_details_id){
        $allowanceData = [];
        if(isset($data['allowance_id'])) {
            for ($i=0; $i < count($data['allowance_id']); $i++) {
                $allowanceData[$i] =[
                    'salary_details_id'    => $salary_details_id,
                    'allowance_id'         => $data['allowance_id'][$i],
                    'amount_of_allowance'  => $data['amount_of_allowance'][$i],
                    'created_at'           => Carbon::now(),
                    'updated_at'           => Carbon::now(),
                ];
            }
        }
        return $allowanceData;
    }



    public function makeEmployeeSalaryDetailsToDeductionDataFormat($data,$salary_details_id){
        $deductionData= [];
        if(isset($data['deduction_id'])) {
            for ($i=0; $i < count($data['deduction_id']); $i++) {
                $deductionData[$i] =[
                    'salary_details_id'    => $salary_details_id,
                    'deduction_id'         => $data['deduction_id'][$i],
                    'amount_of_deduction'  => $data['amount_of_deduction'][$i],
                    'created_at'           => Carbon::now(),
                    'updated_at'           => Carbon::now(),
                ];
            }
        }
        return $deductionData;
    }



    public function makeEmployeeSalaryDetailsToLeaveDataFormat($data,$salary_details_id){
        $leaveData= [];
        if(isset($data['num_of_day'])) {
            for ($i=0; $i < count($data['num_of_day']); $i++) {
                $leaveData[$i] =[
                    'salary_details_id'    => $salary_details_id,
                    'num_of_day'           => $data['num_of_day'][$i],
                    'leave_type_id'        => $data['leave_type_id'][$i],
                    'created_at'           => Carbon::now(),
                    'updated_at'           => Carbon::now(),
                ];
            }
        }
        return $leaveData;
    }



    public function makePayment(Request $request){
        $data['status']         = 1;
        $data['comment']        = $request->comment;
        $data['payment_method'] = $request->payment_method;
        $data['created_by']    = Auth::user()->user_id;
        $data['updated_by']     = Auth::user()->user_id;
        $data['created_at']     = Carbon::now();
        $data['updated_at']     = Carbon::now();
        try{
            SalaryDetails::where('salary_details_id', $request->salary_details_id)->update($data);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            echo "success";
        }else {
           echo "error";
        }
    }



    public function generatePayslip($id){
        $paySlipId  = $id;
        $ifHourly  = SalaryDetails::with(['employee'=>function($q){
            $q->with(['hourlySalaries','department','designation']);
        }])->where('salary_details_id',$paySlipId)->first();

        if($ifHourly->action == 'monthlySalary'){
            $paySlipDataFormat     = $this->paySlipDataFormat($paySlipId);
        }else{
            $companyAddress            = CompanyAddressSetting::first();
            $data = [
                'salaryDetails'            => $ifHourly,
                'companyAddress'           => $companyAddress,
                'paySlipId'                 => $id,
            ];
            return view('admin.payroll.salarySheet.hourlyPaySlip',$data);
        }

        return view('admin.payroll.salarySheet.monthlyPaySlip',$paySlipDataFormat);
    }



    public function paySlipDataFormat($id){
        $printHeadSetting         = PrintHeadSetting::first();
        $salaryDetails            = SalaryDetails::select('salary_details.*','employee.employee_id','employee.department_id','employee.designation_id','department.department_name','designation.designation_name','employee.first_name','employee.last_name','pay_grade.pay_grade_name','employee.date_of_joining')
                                    ->join('employee', 'employee.employee_id','salary_details.employee_id')
                                    ->join('department', 'department.department_id','employee.department_id')
                                    ->join('designation', 'designation.designation_id','employee.designation_id')
                                    ->join('pay_grade', 'pay_grade.pay_grade_id','employee.pay_grade_id')
                                    ->where('salary_details_id',$id)->first();

        $salaryDetailsToAllowance = SalaryDetailsToAllowance::join('allowance', 'allowance.allowance_id','salary_details_to_allowance.allowance_id')
                                    ->where('salary_details_id',$id)->get();

        $salaryDetailsToDeduction = SalaryDetailsToDeduction::join('deduction', 'deduction.deduction_id','salary_details_to_deduction.deduction_id')
                                    ->where('salary_details_id',$id)->get();

        $salaryDetailsToLeave       = SalaryDetailsToLeave::select('salary_details_to_leave.*','leave_type.leave_type_name')
                                    ->join('leave_type', 'leave_type.leave_type_id','salary_details_to_leave.leave_type_id')
                                    ->where('salary_details_id',$id)->get();


        $monthAndYear    = explode('-',$salaryDetails->month_of_salary);
        $start_year      = $monthAndYear[0].'-01';
        $end_year        = $salaryDetails->month_of_salary;

        $financialYearTax = SalaryDetails::select(DB::raw('SUM(tax) as totalTax'))
                            ->where('status',1)
                            ->where('employee_id',$salaryDetails->employee_id)
                            ->whereBetween('month_of_salary',[$start_year,$end_year])
                            ->first();

        return $data = [
            'salaryDetails'            => $salaryDetails,
            'salaryDetailsToAllowance' => $salaryDetailsToAllowance,
            'salaryDetailsToDeduction' => $salaryDetailsToDeduction,
            'paySlipId'                => $id,
            'financialYearTax'         => $financialYearTax,
            'salaryDetailsToLeave'     => $salaryDetailsToLeave,
            'printHeadSetting'         => $printHeadSetting,
        ];
    }



    public function downloadPayslip($id){
        $payslipId = $id;
        $ifHourly  = SalaryDetails::with(['employee'=>function($q){
                        $q->with(['hourlySalaries','department','designation']);
                    }])->where('salary_details_id',$payslipId)->first();

        if($ifHourly->action == 'monthlySalary'){
            $result      =  $this->paySlipDataFormat($payslipId);
        }else{
            $printHeadSetting            = PrintHeadSetting::first();
            $data = [
                'salaryDetails'            => $ifHourly,
                'printHeadSetting'         => $printHeadSetting,
            ];
//          return view('admin.payroll.salarySheet.hourlyPaySlipPdf',$data);
            $pdf = PDF::loadView('admin.payroll.salarySheet.hourlyPaySlipPdf',$data);
            $pdf->setPaper('A4', 'landscape');
            return $pdf->download("payslip.pdf");
        }

        $pdf = PDF::loadView('admin.payroll.salarySheet.monthlyPaySlipPdf',$result);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download("payslip.pdf");
    }



    public function downloadMyPayroll(){
        $printHeadSetting            = PrintHeadSetting::first();
        $results = SalaryDetails::with(['employee'=>function($query){
            $query->with('payGrade');
        }])->where('status',1)->where('employee_id',session('logged_session_data.employee_id'))->orderBy('salary_details_id','DESC')->get();

        $data = [
            'printHead'=>$printHeadSetting,
            'results'=>$results,
        ];

        $pdf = PDF::loadView('admin.payroll.report.pdf.myPayrollPdf',$data);

        $pdf->setPaper('A4', 'landscape');
        return $pdf->download("my-payroll-Pdf.pdf");

    }



    public function paymentHistory(Request $request){
        $results= '';
        if($request->month){
            $results = SalaryDetails::select('salary_details.basic_salary', 'salary_details.gross_salary', 'salary_details.month_of_salary', DB::raw('CONCAT(COALESCE(employee.first_name,\'\'),\' \',COALESCE(employee.last_name,\'\')) AS fullName'),
                'employee.photo', 'pay_grade.pay_grade_name', 'hourly_salaries.hourly_grade', 'department.department_name')
                ->join('employee', 'employee.employee_id', 'salary_details.employee_id')
                ->join('department', 'department.department_id', 'employee.department_id')
                ->leftJoin('pay_grade', 'pay_grade.pay_grade_id', 'employee.pay_grade_id')
                ->leftJoin('hourly_salaries', 'hourly_salaries.hourly_salaries_id', 'employee.hourly_salaries_id')
                ->where('salary_details.status', 1)
                ->where('salary_details.month_of_salary', $request->month)
                ->orderBy('salary_details_id', 'DESC')
                ->get();
        }

        return view('admin.payroll.report.paymentHistory',['results' =>$results,'month'=>$request->month]);
    }



    public function myPayroll() {
		$emp_id=session('logged_session_data.employee_id');
	
        // $results = SalaryDetails::with(['employee'=>function($query){
            // $query->with('payGrade');
        // }])->where('status',1)->where('employee_id',session('logged_session_data.employee_id'))->orderBy('salary_details_id','DESC')->get();
			$salarypage = DB::select("select * from salary_page WHERE employee_id=$emp_id");
			
			$employeeList = DB::select("select * from employee WHERE employee_id=$emp_id");
			//$employeeList    = $this->commonRepository->getEmployeeDetails($emp_id)->first();
			$data = [
                'employeeList'          => $employeeList,
                //'employeeDetails'       => $employeeDetails,
       
            ];
	//var_dump(['employeeList'=>$employeeList[0]]);exit;
        return view('admin.payroll.report.myPayroll',['employeeList'=>$employeeList,'salarypage'=>$salarypage,'empid'=>$emp_id]);
  
             //   return redirect('generateSalarySheet')->with('error', 'No Data.');

    }
    public function PayrollSalary(Request $request) {
		$start_date =  $request->month.'-01';
        $end_date   = date("Y-m-t", strtotime($start_date));
		//$salarypage=DB::select("select sp.*,d.designation_name,e.first_name,e.last_name FROM `salary_page` sp  left join designation as d on d.designation_id=sp.`designation` left join employee  e on e.employee_id=sp.employee_id WHERE  sp.from_date<='$start_date' and IFNULL(sp.to_date,DATE(NOW()))>='$end_date'" );
		$salarypage = DB::select("SELECT s.*,e.first_name,e.last_name FROM `employee` e  join salary_page  s on s.employee_id=e.`employee_id` where e.`status`=1 and e.company_id=".session('logged_session_data.company_id'));
			//$emp_id=$salarypage[0]->employee_id;
			//$employeeList = DB::select("select * from employee WHERE employee_id=$emp_id");
			//$employeeList    = $this->commonRepository->getEmployeeDetails($emp_id)->first();
			//$data = [
              //  'employeeList'          => $employeeList,
                //'employeeDetails'       => $employeeDetails,
       
           // ];
	//var_dump(['salarypage'=>$salarypage]);exit;
        return view('admin.payroll.report.payrollsalary',['salarypage'=>$salarypage]);
  
              //  return redirect('generateSalarySheet')->with('error', 'No Data.');

    }



}
