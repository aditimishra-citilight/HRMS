<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests;
use Redirect;
use View;
use Mail;
class sendController extends Controller
{
public function send(request $req)
{
$mailid = "nitesh.vyas@citilight.co";
$subject = 'News Information.';
$data = array('email' => $mailid, 'subject' => $subject);
Mail::send('emails.newsinfo', $data, function ($message) use ($data) {
$message->from('niteshvyasbhl@gmail.com', 'News Information');
$message->to($data['email']);
$message->subject($data['subject']);
});
return redirect()->back()->with('message','Successfully Send Your Mail Id.');
}
}