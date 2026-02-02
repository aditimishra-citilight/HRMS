<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;

use App\Model\Compoff;

use Illuminate\Http\Request;
use App\Model\Employee;
use App\Lib\Enumerations\UserStatus;


class CompOffController extends Controller
{

   public function compofflist(Request $request){
    $employeeList = Employee::where('status',UserStatus::$ACTIVE)                    
    ->where('company_id', session('logged_session_data.company_id'))
    ->get();
    $results=[];
    //var_dump( $employeeList );
    if($_POST){
        if($request->employee_id==NULL)
        {
            $results = Compoff::with(['employee'])
            // ->where('status',LeaveStatus::$APPROVE)
             ->whereDate('from_date','>=',dateConvertFormtoDB($request->from_date))
             ->whereDate('to_date','<=',dateConvertFormtoDB($request->to_date))
             ->get();
      // var_dump($results);exit;
    }
    else {
        $results = Compoff::with(['employee'])
                   // ->where('status',LeaveStatus::$APPROVE)
                    ->where('employee_id',$request->employee_id)

                    ->whereDate('from_date','>=',dateConvertFormtoDB($request->from_date))
                    ->whereDate('to_date','<=',dateConvertFormtoDB($request->to_date))
                    ->get();
    }
}
//var_dump($results);exit;
//var_dump('admin.leave.setup.compoflist',['results'=>$results,'employeeList'=>$employeeList,'employee_id'=>$request->employee_id,'from_date'=>$request->from_date,'to_date'=>$request->to_date ]);
    return view('admin.leave.setup.compoflist',['results'=>$results,'employeeList'=>$employeeList,'employee_id'=>$request->employee_id,'from_date'=>$request->from_date,'to_date'=>$request->to_date ]);
   }


 public function compoff(){
         $employeeList = Employee::where('status',UserStatus::$ACTIVE)                    
         ->where('company_id', session('logged_session_data.company_id'))
         ->get();
        return view('admin.leave.setup.compoff_config',['employeeList' => $employeeList]);
    }
  public function Compoffstore(Request $request){
		   $input= $request->all();
        $input['from_date'] = dateConvertFormtoDB($request->from_date);
        $input['to_date']   = dateConvertFormtoDB($request->to_date);
        try{
			//var_dump($input);
            Compoff::create($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            return redirect('compoff/compoff')->with('success', 'successfully saved.');
        }else {
           // return redirect('compoff/compoff')->with('error', 'Something Error Found !, Please try again.');
        }


}
}
