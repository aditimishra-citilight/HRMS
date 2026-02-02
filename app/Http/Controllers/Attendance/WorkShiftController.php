<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Requests\WorkShiftRequest;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Model\WorkShift;
use App\Model\Employee;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;


class WorkShiftController extends Controller
{

    public function index(){
        $results = WorkShift::where('company_id',session('logged_session_data.company_id'))->orderBy('work_shift_id','desc')->get();
        return view('admin.attendance.workShift.index',['results' => $results]);
    }


    public function create(){
        $shift = DB::table('week')
    ->selectRaw('*')
    ->get();
  //  var_dump($shift );exit;
        return view('admin.attendance.workShift.form',['shifts' => $shift]);
    }


    public function store(WorkShiftRequest $request){
        $input = $request->all();
        $input['company_id']=session('logged_session_data.company_id');
        $input['shift_name']  = $_POST['shift_name'];
        $input['start_time']  = date("H:i:s", strtotime($_POST['start_time']));
        $input['end_time']   = date("H:i:s", strtotime($_POST['end_time']));
        $input['late_count_time']  = date("H:i:s", strtotime($_POST['late_count_time']));
        $input['latitude']  = $_POST['latitude'];
        $input['longitude']  = $_POST['longitude'];
        $input['range_km']  = $_POST['range_km'];
        $input['geo_fance_status']  = $_POST['geo_fance_status'];
        try{
            WorkShift::create($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }
        if($bug==0){
            return redirect('workShift')->with('success', 'Work shift successfully saved.');
        }else {
            return redirect('workShift')->with('error', 'Something Error Found !, Please try again.');
        }
    }

	
    public function edit($id){
        $editModeData   = WorkShift::findOrFail($id);
        return view('admin.attendance.workShift.form',['editModeData' => $editModeData]);
    }


    public function update(WorkShiftRequest $request,$id) {
        $data               = WorkShift::findOrFail($id);
        $input              = $request->all();
        $input['shift_name']  = $_POST['shift_name'];
        $input['start_time']  = date("H:i:s", strtotime($_POST['start_time']));
        $input['end_time']   = date("H:i:s", strtotime($_POST['end_time']));
        $input['late_count_time']  = date("H:i:s", strtotime($_POST['late_count_time']));
        $input['latitude']  = $_POST['latitude'];
        $input['longitude']  = $_POST['longitude'];
        $input['range_km']  = $_POST['range_km'];
        $input['geo_fance_status']  = $_POST['geo_fance_status'];
        
        try{
            $data->update($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            return redirect()->back()->with('success', 'Work shift successfully updated. ');
        }else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }


    public function destroy($id){

        $count = Employee::where('work_shift_id','=',$id)->count();

        if($count>0){
         
          return "hasForeignKey";
        }

        try{
            $data = WorkShift::findOrFail($id);
            $data->delete();
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            echo "success";
        }elseif ($bug == 1451) {
            echo 'hasForeignKey';
        } else {
            echo 'error';
        }
    }


}
