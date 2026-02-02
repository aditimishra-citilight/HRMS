<?php

namespace App\Http\Controllers\User;

use App\Http\Requests\ChangePasswordRequest;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

use App\User;
use App\Model\Employee;
use App\Lib\Enumerations\UserStatus;
use App\Http\Requests\ResetPasswordRequest;


class ResetPasswordController extends Controller
{

    public function index() {
   $employeeList = Employee::where('status',UserStatus::$ACTIVE)
        ->where('company_id',session('logged_session_data.company_id'))
        ->get();
        return view('admin.user.user.resetpassword',['employeeList' => $employeeList]);
    }


 public function update(ResetPasswordRequest $request)
{
    User::where('user_id', $request->user_id)->update([
        'password' => Hash::make($request->password)
    ]);

    return redirect()->back()->with('success', 'Password successfully updated.');
}



}
