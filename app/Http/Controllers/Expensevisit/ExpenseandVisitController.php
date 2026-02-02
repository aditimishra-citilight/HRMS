<?php

namespace App\Http\Controllers\Expensevisit;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Employee;
use App\Model\Expense;
use Illuminate\Support\Facades\DB;


class ExpenseandVisitController extends Controller
{
public function ExpenseReport(Request $request){

          $start=dateConvertFormtoDB("$request->from_date");
          $end=dateConvertFormtoDB($request->to_date);
          //   // $results = EmployeeoutdoorPunch::select(DB::raw('employee.first_name,employee.last_name,employee_outdoor.*'))->with(['employee'])
          
          //   //   ->Join('employee', 'employee.employee_id', '=','employee_outdoor.employee_id')
          //   $results = Expense::whereBetween(DB::raw(DATE('createdby')), [$start, $end])
          //  // ->where('employee.company_id', session('logged_session_data.company_id'))
          //   ->orderBy('id', 'desc')
          //   ->get();
       
          $results = DB::table('expense')
          ->select('*')
          ->whereRaw("date(createdby) BETWEEN '$start' AND '$end'")
          ->orderby('createdby','desc')
          ->get();
        //  var_dump( $results );
  return view('admin.expensevisit.expensereport',['results' => $results,'from_date'=>$request->from_date,'to_date'=>$request->to_date]);
     
}
public function dailyvisit(Request $request){

  $start=dateConvertFormtoDB("$request->from_date");
  $end=dateConvertFormtoDB($request->to_date);
  //   // $results = EmployeeoutdoorPunch::select(DB::raw('employee.first_name,employee.last_name,employee_outdoor.*'))->with(['employee'])
  
  //   //   ->Join('employee', 'employee.employee_id', '=','employee_outdoor.employee_id')
  //   $results = Expense::whereBetween(DB::raw(DATE('createdby')), [$start, $end])
  //  // ->where('employee.company_id', session('logged_session_data.company_id'))
  //   ->orderBy('id', 'desc')
  //   ->get();

  $results = DB::table('daily_visit')
  ->select('*')
  ->Join('employee', 'employee.employee_id', '=','daily_visit.employee_id')
  ->whereRaw("date(daily_visit.created_at) BETWEEN '$start' AND '$end'")
  ->orderby('daily_visit.created_at','desc')
  ->get();
  //var_dump( $results );
return view('admin.expensevisit.dailyvisit',['results' => $results,'employee_id'=>$request->employee_id,'from_date'=>$request->from_date,'to_date'=>$request->to_date]);

}
}
