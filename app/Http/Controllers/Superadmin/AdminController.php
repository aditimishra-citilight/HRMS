<?php

namespace App\Http\Controllers\Superadmin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\CompanyMaster;
use App\Model\Employee;
use Illuminate\Support\Facades\Hash;

use App\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{


    public function index() {
        if(session('admin_session_data.admin_id')=="")
        {
            return redirect()->intended(url('/admin'));
        }
        $allUsers = CompanyMaster::orderBy('company_id', 'desc')->get();
        // if(Auth::check()){
        //     return redirect()->intended(url('/dashboard'));
        // }

        return view('admin.superadmin.index',['data'=>$allUsers]);
    
    }
    public function create(){
        if(session('admin_session_data.admin_id')=="")
        {
            return redirect()->intended(url('/admin'));
        }
        return view('admin.superadmin.addCompany');
    }


    public function store(Request $request){

        if(session('admin_session_data.admin_id')=="")
        {
            return redirect()->intended(url('/admin'));
        }
        $file 	= $request->file('attach_file');
        $allUsers = User::where('user_name', $request->user_name)->get();
        $input = $request->all();
        if(count($allUsers)>=1)
        {
            return back()->with('error', 'User name already exist please try again');
        }
        if($file){
            $fileName = md5(str_random(30).time().'_'.$request->file('attach_file')).'.'.$request->file('attach_file')->getClientOriginalExtension();
            $request->file('attach_file')->move('uploads/company_logo/',$fileName);
            $input['company_logo'] = $fileName;
           // echo $input['company_logo']; exit;
        }
        try{
           
         //   $input = $request->all();
         //Insert into Company Master
            $parentData=CompanyMaster::create($input);
          
            $employeeAccountDataFormat  = AdminController::makeEmployeeAccountDataFormat($request->all());
            //User table insertion
            $employeeAccountDataFormat['company_id'] = $parentData->company_id;
            $employeeAccountDataFormat['user_name']=$employeeAccountDataFormat['user_name'].$request->company;

            $parent = User::create($employeeAccountDataFormat);
            $allUsers = User::where('company_id', $parentData->company_id)->first();


            //insert Employee Table

            $results = Employee::orderBy('employee_id', 'DESC')->first();
                $finger_id= $results->finger_id+1;
            $test = DB::insert("insert into employee(user_id,first_name,company_id,email,finger_id)values(?,?,?,?,?)",
            [$allUsers->user_id,"$allUsers->user_name","$parentData->company_id","$request->company_email",$finger_id]);
            $bug = 0;
        }
        catch(\Exception $e){
            echo $e->getMessage();exit;
        $bug = 1;
        }

        if($bug==0){
         return redirect('admindashboard')->with('success', 'Company added successfully saved.');
        } else {
           return redirect('admindashboard')->with('error', 'Something error found !, Please try again.');
        }
    }
    public function update(Request $request){

        $file 	= $request->file('attach_file');
        $data =CompanyMaster::FindOrFail( $request->id);
        
        $input = $request->all();
        if($file){
            $fileName = md5(str_random(30).time().'_'.$request->file('attach_file')).'.'.$request->file('attach_file')->getClientOriginalExtension();
            $request->file('attach_file')->move('uploads/company_logo/',$fileName);
            $input['company_logo'] = $fileName;
           // echo $input['company_logo']; exit;
        }
        try{
            $id=$data->company_id;
            $allUsers = User::where('company_id', $data->company_id)->first();
            if($allUsers->password==$request->password)
            {
               // var_dump('UPDATE user SET user_name='."'".$request->user_name."'".'WHERE user_name ='."'".$request->user."'");exit;
                $test = DB::update(DB::raw('UPDATE user SET user_name='."'".$request->user_name."'".',status='."'".$request->status."'" .'WHERE user_name ='."'".$request->user."'"));
            }
            else {
                $passowrd=Hash::make($request->password);
                $test = DB::update(DB::raw('UPDATE user SET user_name='."'".$request->user_name."'".',password='."'".$request->password."'" .',status='."'".$request->status."'" .'WHERE user_name ='."'".$request->user."'"));
            }
            
           
            $data->update($input);
            $bug = 0;
        }
        catch(\Exception $e){
            echo $e;exit;
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            return  redirect('admindashboard')->with('success', 'Company successfully updated.');
        } else {
            return redirect()->back()->with('error', 'Something error found !, Please try again.');
        }
    }
    public function edit($id){
        if(session('admin_session_data.admin_id')=="")
        {
            return redirect()->intended(url('/admin'));
        }
        $editModeData =CompanyMaster::FindOrFail($id);
        $userList = User::where('company_id', $editModeData->company_id)->first();

        $data = [
            'userList'          =>$userList,
            'company'          =>$editModeData,
        ];        

        //var_dump( $userList->user_name);exit;
        return view('admin.superadmin.editCompany',$data);
    }
    public function makeEmployeeAccountDataFormat($data,$action = false){
        $employeeAccountData['role_id']     = $data['role_id'];
        if($action != 'update'){
            $employeeAccountData['password']    = Hash::make($data['password']);
        }
        $employeeAccountData['user_name']   = $data['user_name'];
        $employeeAccountData['status']      = $data['status'];
        $employeeAccountData['created_by']  =session('admin_session_data.admin_id');
        $employeeAccountData['updated_by']  =session('admin_session_data.admin_id');

        return $employeeAccountData;
    }
}