<?php

namespace App\Http\Controllers\AwardNoticeAndTraining;

use App\Http\Controllers\Controller;

use App\Http\Requests\NoticeRequest;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

use App\Model\Policy;
use App\Model\Employee;
use App\Lib\Enumerations\UserStatus;
use App\Http\Controllers\MailController;
use Mail;

class PolicyController extends Controller
{

    protected $MailController;
    public function __construct(MailController $mailcontroller){
        $this->MailController = $mailcontroller;
      }
    public function index(){
        $results = Policy::where('company_id',session('logged_session_data.company_id'))->orderBy('notice_id','DESC')->get();
        return view('admin.policies.index',['results' => $results]);
    }

 

    public function create(){
        return view('admin.policies.form');
    }



    public function store(NoticeRequest $request) {
        $empemail=array();
        $name=array();
        
        $employeeList = Employee::where('status',UserStatus::$ACTIVE)->get();
        foreach($employeeList as $email)
        {
            $empemail[]=$email->email;
            $name[]=$email->first_name." ".$email->last_name;
        
        }
        
         $file 	= $request->file('attach_file');
        $input  = $request->all();
        $input['company_id']=session('logged_session_data.company_id');
        $input['created_by'] = Auth::user()->user_id;
        $input['updated_by'] = Auth::user()->user_id;
        $input['publish_date'] = dateConvertFormtoDB($request->publish_date);
       // var_dump($empemail);
        $description=$request->description;
        $title=$request->title;
     //   $mailsend=$this->MailController->mail_send_policy($name,$empemail,$description,$title);

        if($file){
            $fileName = md5(str_random(30).time().'_'.$request->file('attach_file')).'.'.$request->file('attach_file')->getClientOriginalExtension();
            $request->file('attach_file')->move('uploads/notice/',$fileName);
            $input['attach_file'] = $fileName;
        }
		$input['company_id']=session('logged_session_data.company_id');
        try{
            Policy::create($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            return redirect('/policy')->with('success', 'Policy Successfully saved.');
        }else {
            return redirect('/policy')->with('error', 'Something Error Found !, Please try again.');
        }
    }



    public function show($id){
        $editModeData = Policy::with('createdBy')->where('company_id',session('logged_session_data.company_id'))->where('notice_id',$id)->first();
        return view('admin.policies.details',compact('editModeData'));
    }
    
    public function policies(){
       // var_dump("aaa");
        $results = Policy::where('company_id',session('logged_session_data.company_id'))->orderBy('notice_id','DESC')->get();
        return view('admin.policies.emppolicy',['results' => $results]);
    }


    public function edit($id){
        $editModeData = Policy::FindOrFail($id);
        return view('admin.policies.form',compact('editModeData'));
    }



    public function update(NoticeRequest $request,$id) {
		
		$file = $request->file('attach_file');
        $data = Policy::FindOrFail($id);
        $input = $request->all();
        $input['created_by'] = Auth::user()->user_id;
        $input['updated_by'] = Auth::user()->user_id;
        $input['publish_date'] = dateConvertFormtoDB($request->publish_date);

        
        if($file){
            $fileName = md5(str_random(30).time().'_'.$request->file('attach_file')).'.'.$request->file('attach_file')->getClientOriginalExtension();
            $request->file('attach_file')->move('uploads/notice/',$fileName);
            if(file_exists('uploads/notice/'.$data->attach_file) AND !empty($data->attach_file)){
                unlink('uploads/notice/'.$data->attach_file);
            }
            $input['attach_file'] = $fileName;
        }

        try{
            $data->update($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            return redirect()->back()->with('success', 'Policy Successfully Updated.');
        }else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }



    public function destroy($id){
        try{
            $data = Policy::FindOrFail($id);
            if (!is_null($data->attach_file))
            {
                if(file_exists('uploads/notice/'.$data->attach_file) AND !empty($data->attach_file))
                {
                    unlink('uploads/notice/'.$data->attach_file);
                }
            }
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
