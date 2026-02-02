<?php

namespace App\Http\Controllers\User;

use App\Lib\Enumerations\UserStatus;

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;

use App\Http\Requests\LoginRequest;

use Illuminate\Http\Request;

use App\Model\Adminlogin;

use Session;


class AdminController extends Controller
{


    public function index() {
        // if(Auth::check()){
        //     return redirect()->intended(url('/dashboard'));
        // }

        return view('admin.admin_login');

    }



    public function Auth (Request $request){
       $adminuser= Adminlogin::where('admin_user',$request->user_name)
        ->where('admin_pass',$request->user_password)
        ->get();
       
        
      if(count($adminuser))
      {
        foreach($adminuser as $results){
        //var_dump();
         $user_data = [
    
          "admin_id"   => $results->admin_id,
          
      ];
        }
        
       session()->put('admin_session_data', $user_data);
       return redirect()->intended(url('/superadmin/admindashboard'));
      }
      else {
        return redirect(url('/admin'))->withInput()->with('error','User name or password does not matched');
      }
    // ->selectRaw('count(*) as user_count, status')
    // ->where('status', '<>', 1)
    // ->groupBy('status')
    // ->get();
        // if (Auth::attempt(['admin_user'=>$request->user_name,'admin_pass'=>$request->user_password])) {
        //     // $userStatus = Auth::user()->status;
        //     // if ($userStatus == UserStatus::$ACTIVE) {
        //     //     $employee = Employee::where('user_id',Auth::user()->user_id)->first();
        //     //     $user_data = [
        //     //         "user_id"       => Auth::user()->user_id,
        //     //         "user_name"     => Auth::user()->user_name,
        //     //         "role_id"       => Auth::user()->role_id,
        //     //         "employee_id"   => $employee->employee_id,
        //     //         "email"         => $employee->email,
        //     //     ];
        //       //  session()->put('logged_session_data', $user_data);
        //         //return redirect()->intended(url('/dashboard'));
        //     // } elseif ($userStatus == UserStatus::$INACTIVE) {
        //     //     Auth::logout();
        //     //     return redirect(url('/'))->withInput()->with('error','You are temporary blocked. please contact to admin');
        //     // } else{
        //     //     Auth::logout();
        //     //     return redirect(url('/'))->withInput()->with('error','You are terminated. please contact to admin');
        //     // }
        // }else {
        //     return redirect(url('/'))->withInput()->with('error','User name or password does not matched');
        // }
    }



    public function logout(){
        Session::flush();
        return redirect(url('/admin'))->with('success','logout successful ..!');
    }


}
