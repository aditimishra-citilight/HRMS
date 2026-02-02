<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;

use App\Model\CausalLeaveRule;

use Illuminate\Http\Request;


class CausalLeaveConfigureController extends Controller
{

   public function index(){
       $data = CausalLeaveRule::first();
       return view('admin.leave.setup.causalLeaveConfigure',['data' => $data]);
   }



   public function updateEarnLeaveConfigure(Request $request){
       $input   = $request->all();
       $data = CausalLeaveRule::findOrFail($request->causal_leave_rule_id);

       try{
           $data->update($input);
           $bug = 0;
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
