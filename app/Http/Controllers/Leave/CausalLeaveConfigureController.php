<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;

use App\Model\CausalLeaveRule;

use Illuminate\Http\Request;


class CausalLeaveConfigureController extends Controller
{

   public function index(){
       $data = CausalLeaveRule::where('company_id',session('logged_session_data.company_id'))->first();
       return view('admin.leave.setup.causalLeaveConfigure',['data' => $data]);
   }



   public function updateEarnLeaveConfigure(Request $request){
       $input   = $request->all();
     
       try{
        $earncount = CausalLeaveRule::where('company_id',session('logged_session_data.company_id'))->get();
    
        if( count($earncount)>=1)
        {
            $data = CausalLeaveRule::findOrFail($request->causal_leave_rule_id);

        $input['company_id']=session('logged_session_data.company_id');
           $data->update($input);
           $bug = 0;
        }
        else {
            $input['company_id']=session('logged_session_data.company_id');
            CausalLeaveRule::create($input);
            $bug = 0;
        }

       }
       catch(\Exception $e){
          
           $bug = $e->errorInfo[1];
       }

       if($bug==0){
           return "success";
       }else {
           return "error";
       }
   }



}
