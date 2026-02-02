<?php

namespace App\Http\Controllers\AwardNoticeAndTraining;

use App\Http\Controllers\Controller;

use App\Http\Requests\NoticeRequest;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

use App\Model\Notice;
use App\Model\UserToken;


class NoticeController extends Controller
{


    public function index(){
        $results = Notice::where('company_id',session('logged_session_data.company_id'))->orderBy('notice_id','DESC')->get();
        return view('admin.notice.index',['results' => $results]);
    }



    public function create(){
        return view('admin.notice.form');
    }



    public function store(NoticeRequest $request) {
		
		$file 	= $request->file('attach_file');
        $input  = $request->all();
        $input['created_by'] = Auth::user()->user_id;
        $input['updated_by'] = Auth::user()->user_id;
        $input['publish_date'] = dateConvertFormtoDB($request->publish_date);
        
        if($file){
            $fileName = md5(str_random(30).time().'_'.$request->file('attach_file')).'.'.$request->file('attach_file')->getClientOriginalExtension();
            $request->file('attach_file')->move('uploads/notice/',$fileName);
            $input['attach_file'] = $fileName;
        }
        $input['company_id']=session('logged_session_data.company_id');
        try{
            Notice::create($input);
            $bug = 0;
        }
        catch(\Exception $e){
            $bug = $e->errorInfo[1];
        }

        if($bug==0){
            NoticeController::sendNotification($request->title,$request->description);
            
        return redirect('notice')->with('success', 'Notice Successfully saved.');
        }else {
            return redirect('notice')->with('error', 'Something Error Found !, Please try again.');
        }
    }



    public function show($id){
        $editModeData = Notice::with('createdBy')->where('notice_id',$id)->first();
        return view('admin.notice.details',compact('editModeData'));
    }



    public function edit($id){
        $editModeData = Notice::FindOrFail($id);
        return view('admin.notice.form',compact('editModeData'));
    }



    public function update(NoticeRequest $request,$id) {
		
		$file = $request->file('attach_file');
        $data = Notice::FindOrFail($id);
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
            return redirect()->back()->with('success', 'Notice Successfully Updated.');

        }else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }

    public function sendNotification($title,$body)
    {
        $firebaseToken = UserToken::whereNotNull('token')->pluck('token')->all();
        $SERVER_API_KEY = 'AAAARZzXg0E:APA91bE7WSwQ_ptA6BI1E7pE-kuq5RgJ6XO2fiIo9rzx6af8gypq53dbX7HyS1PF-BqPAfc9TErar_WDzEAqlLCBD0NVSea6R7d_YOcyVjvNtVOsWN1ndlF1mvRQj65aDyA-dgGKUwez';

        $data = [
            "registration_ids" => $firebaseToken,
            "notification" => [
                "title" => $title,
                "body" => $body,  
            ]
        ];
        $dataString = json_encode($data);
  
        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];
  
        $ch = curl_init();
  
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
              
        $response = curl_exec($ch);

       // dd($response);
    }

    public function destroy($id){
        try{
            $data = Notice::FindOrFail($id);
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
