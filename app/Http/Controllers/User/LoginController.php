<?php

namespace App\Http\Controllers\User;

use App\Lib\Enumerations\UserStatus;

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;

use App\Http\Requests\LoginRequest;


use Illuminate\Http\Request;

use App\Model\Employee;

use App\Model\CompanyMaster;

use Session;


class LoginController extends Controller
{


    public function index() {
       // LoginController::dynamiclogin("/citilight");
        // if(Auth::check()){
        //     return redirect()->intended(url('/dashboard'));
        // }

        //return view('admin.login');
        return redirect('/citilight/login');
    }
    public function dynamiclogin($slug) {
     //   var_dump($slug);
        if(Auth::check()){
            return redirect()->intended(url('/dashboard'));
        }
        // $results = CompanyMaster::Where('company_name', 'like', '%' . $slug . '%')->get();
        // if(!$results){
        //     return response()->view('errors.404', [], 404);
        // }
        return view('admin.login_dynmic',['slug'=>$slug]);

    }



    public function Auth(LoginRequest $request){    
        if (Auth::attempt(['user_name'=>$request->user_name,'password'=>$request->user_password])) {
            $userStatus = Auth::user()->status;
            if ($userStatus == UserStatus::$ACTIVE) {
                $employee = Employee::where('user_id',Auth::user()->user_id)->first();
                $employee_id=0;
                $employee_email="";
                if(isset($employee->employee_id)||isset($employee->email) )
                {
                    $employee_id=$employee->employee_id;
                    $employee_email= $employee->email;
                }
            
                $user_data = [
                    "user_id"       => Auth::user()->user_id,
                    "user_name"     => Auth::user()->user_name,
                    "role_id"       => Auth::user()->role_id,
                    "company_id"    => Auth::user()->company_id,
                    "employee_id"   =>$employee_id,
                    "email"         => $employee_email,
                ];
                session()->put('logged_session_data', $user_data);
                return redirect()->intended(url('/dashboard'));
            } elseif ($userStatus == UserStatus::$INACTIVE) {
                Auth::logout();
                return redirect(url('/'))->withInput()->with('error','You are temporary blocked. please contact to admin');
            } else{
                Auth::logout();
                return redirect(url('/'))->withInput()->with('error','You are terminated. please contact to admin');
            }
        }else {
            return redirect(url('/'))->withInput()->with('error','User name or password does not matched');
        }
    }
    public function Auth_user(LoginRequest $request){  
        // if($request->company_name=='@citilight')
        // {
        // $user=$request->user_name; 
        // } 
       // else {
        $user=$request->user_name.$request->company_name; 
       // }
        //var_dump($user);
        if (Auth::attempt(['user_name'=> $user,'password'=>$request->user_password])) {
            $userStatus = Auth::user()->status;
            if ($userStatus == UserStatus::$ACTIVE) {
                $employee = Employee::where('user_id',Auth::user()->user_id)->first();
                $employee_id=0;
                $employee_email="";
                if(isset($employee->employee_id)||isset($employee->email) )
                {
                    $employee_id=$employee->employee_id;
                    $employee_email= $employee->email;
                }
            
                $user_data = [
                    "user_id"       => Auth::user()->user_id,
                    "user_name"     => Auth::user()->user_name,
                    "role_id"       => Auth::user()->role_id,
                    "company_id"    => Auth::user()->company_id,
                    "employee_id"   =>$employee_id,
                    "email"         => $employee_email,
                    "company_name"=>$request->company_name
                ];
                session()->put('logged_session_data', $user_data);
                return redirect()->intended(url('/dashboard'));
            } elseif ($userStatus == UserStatus::$INACTIVE) {
                Auth::logout();
                return back()->withInput()->with('error','You are temporary blocked. please contact to admin');
            } else{
                Auth::logout();
                return redirect(url('/'.$request->company_name.'/login'))->withInput()->with('error','You are terminated. please contact to admin');
            }
        }else {
            return back()->withInput()->withInput()->with('error','User name or password does not matched');
        }
    }



    public function logout(){
        Auth::logout();
        Session::flush();
        return redirect(url('/'))->with('success','logout successful ..!');
    }
    public function logout_dynamic($slug){
        Auth::logout();
        Session::flush();
        return redirect(url('/'.$slug.'/login'))->with('success','logout successful ..!');
    }


}
