<?php

namespace App\Http\Controllers\payroll;

use App\Model\SalaryDeductionForLateAttendance;

use App\Http\Controllers\Controller;
use App\Repositories\CommonRepository;
use App\Model\SalaryDetailSave;

use App\Model\Employee;
use Illuminate\Http\Request;



class SalaryPageController extends Controller
{
    protected $commonRepository;
    protected $payrollRepository;

    public function __construct(CommonRepository $commonRepository){
        $this->commonRepository     = $commonRepository;
    }


    public function index()
    {
          $employeeList = $this->commonRepository->employeeLists(session('logged_session_data.company_id'));
       // return view('admin.payroll.salarySheet.generateSalarySheet',['employeeList' =>$employeeList]);
        return view('admin.payroll.salarySheet.configsalary',['employeeList' =>$employeeList]);
    }

 public function EmployeeSalarypage(Request $request){

        // $query =  DB::select("SELECT temp.* FROM (
                    // SELECT DATE_FORMAT(date,'%Y-%m') AS yearAndMonth,view_employee_in_out_data.finger_print_id,employee.employee_id FROM view_employee_in_out_data 
                    // JOIN employee ON employee.finger_id = view_employee_in_out_data.finger_print_id
                    // ) AS temp WHERE yearAndMonth='$request->month' AND employee_id = $request->employee_id");

        // if(count($query) <= 0){
            // return redirect('generateSalarySheet/create')->with('error', 'No attendance found.');
        // }

         $queryResult = SalaryDetailSave::where('employee_id',$request->employee_id)->count();
         if($queryResult > 0){
             return redirect('generateSalarySheet')->with('error', 'Employee already Exist');
         }

      
        return view('admin.payroll.salarySheet.salarypage',$data);
    }

}
