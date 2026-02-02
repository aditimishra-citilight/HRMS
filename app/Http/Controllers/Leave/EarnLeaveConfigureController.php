<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;

use App\Model\EarnLeaveRule;

use Illuminate\Http\Request;


class EarnLeaveConfigureController extends Controller
{

   public function index(){
       $data = EarnLeaveRule::where('company_id',session('logged_session_data.company_id'))->first();
       return view('admin.leave.setup.earnLeaveConfigure',['data' => $data]);
   }



   public function updateEarnLeaveConfigure(Request $request){
       $input   = $request->all();
      

       try{
        $earncount = EarnLeaveRule::where('company_id',session('logged_session_data.company_id'))->get();
    
        if( count($earncount)>=1)
        {
            $data = EarnLeaveRule::findOrFail($request->earn_leave_rule_id);
        $input['company_id']=session('logged_session_data.company_id');
           $data->update($input);
           $bug = 0;
      
        }
        else {
            $input['company_id']=session('logged_session_data.company_id');
            EarnLeaveRule::create($input);
            $bug = 0;
        }
    }
       catch(\Exception $e){
          // echo $e;
           $bug = $e->errorInfo[1];
       }

       if($bug==0){
           return "success";
       }else {
           return "error";
       }
   }



}
