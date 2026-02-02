<?php

namespace App\Http\Controllers\Setting;

use App\Model\PrintHeadSetting;
use Illuminate\Support\Facades\Validator;

use App\Model\Company\master;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Model\CompanyMaster;

class GeneralSettingController extends Controller
{


    public function index()
    {
        //$data = CompanyMaster::orderBy('company_id', 'desc')->get();
        // if(Auth::check()){
        //     return redirect()->intended(url('/dashboard'));
        // }
        $printHeadData  = PrintHeadSetting::first();
        $editModeData =CompanyMaster::FindOrFail(session('logged_session_data.company_id'));
        $data = [
            'printHeadData'          =>$printHeadData,
            'company'          =>$editModeData,
        ];    
       
        return view('admin.setting.generalSetting',$data);
    }


    public function store(Request $request)
    {
        $validator=validator::make($request->all(),[
            'address'=>'required|max:2000',
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }


        $input = $request->all();
        try{
            CompanyAddressSetting::create($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug == 0){
            return redirect('generalSettings')->with('success', 'Company Address Successfully saved.');
        }else {
            return  redirect('generalSettings')->with('error', 'Something Error Found !, Please try again.');
        }
    }


    public function update(Request $request,$id)
    {
        // $validator=validator::make($request->all(),[
        //     'company_phone' => 'required|digit|size:11'

        // ]);

        // if($validator->fails()){
        //     return redirect()->back()->withErrors($validator)->withInput();
        // }
        $file 	= $request->file('attach_file');
        $data = CompanyMaster::FindOrFail($id);
          $file 	= $request->file('attach_file');
          $input = $request->all();
          if($file){
            $fileName = md5(str_random(30).time().'_'.$request->file('attach_file')).'.'.$request->file('attach_file')->getClientOriginalExtension();
            $request->file('attach_file')->move('uploads/company_logo/',$fileName);
            $input['company_logo'] = $fileName;
           // echo $input['company_logo']; exit;
        }
      
        try{
            $data->update($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug == 0){
            return redirect('generalSettings')->with('success', 'Company  Successfully Updated.');
        }else {
            return redirect('generalSettings')->with('error', 'Something Error Found !, Please try again.');
        }
    }


    public function printHeadSettingsStore(Request $request)
    {
        $validator=validator::make($request->all(),[
            'description'=>'required|max:2000',
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }


        $input = $request->all();
        try{
            PrintHeadSetting::create($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            return redirect('generalSettings')->with('success', 'Print Head Successfully saved.');
        }else {
            return redirect('generalSettings')->with('error', 'Something Error Found !, Please try again.');
        }
    }


    public function printHeadSettingsUpdate(Request $request,$id)
    {
        $validator=validator::make($request->all(),[
            'description'=>'required|max:2000',
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = PrintHeadSetting::FindOrFail($id);
        $input = $request->all();
        try{
            $data->update($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug == 0){
            return redirect('generalSettings')->with('success', 'Print Head Successfully Updated.');
        }else {
            return redirect('generalSettings')->with('error', 'Something Error Found !, Please try again.');
        }
    }



}
