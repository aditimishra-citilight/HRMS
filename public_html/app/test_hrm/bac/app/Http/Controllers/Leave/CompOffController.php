<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;

use App\Model\Compoff;

use Illuminate\Http\Request;
use App\Model\Employee;
use App\Lib\Enumerations\UserStatus;


class CompOffController extends Controller
{

   public function index(){
       $data = CausalLeaveRule::first();
       return view('admin.leave.setup.causalLeaveConfigure',['data' => $data]);
   }


 public function compoff(){
         $employeeList = Employee::where('status',UserStatus::$ACTIVE)->get();
        return view('admin.leave.setup.compoff_config',['employeeList' => $employeeList]);
    }
  public function Compoffstore(Request $request){
		   $input              = $request->all();
        $input['application_from_date'] = dateConvertFormtoDB($input['application_from_date']);
        $input['application_to_date']   = dateConvertFormtoDB($input['application_to_date']);
        try{
            Compoff::create($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            return redirect('manageHoliday')->with('success', 'successfully saved.');
        }else {
            return redirect('manageHoliday')->with('error', 'Something Error Found !, Please try again.');
        }


}
}
