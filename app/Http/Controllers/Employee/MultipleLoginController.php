<?php

namespace App\Http\Controllers\Employee;

use App\Http\Requests\DesignationRequest;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Model\Multiplelogin;

use App\Model\Employee;



class MultipleLoginController extends Controller
{

    public function index(){
        $results = Multiplelogin::with(['userName'])->where ('company_id',session('logged_session_data.company_id'))
     ->get();
    // var_dump($results);
    return view('admin.employee.multiplelogin.index',['results'=>$results]);
    }


 

    public function destroy($id){
         
     
        try{
            $department = Multiplelogin::FindOrFail($id);
            $department->delete();
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            echo "success";
        }else {
            echo 'error';
        }
    }
}
