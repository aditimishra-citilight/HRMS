<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('api-test',function(){

     return "oh Yaa";

});

#Route::post('attendnance','Attendance\ApiController@store');
#Route::post('Leave_balance','Attendance\ApiController@summaryReportDataFormat');

Route::post('attendnance','Attendance\ApiController@store');
Route::post('Leave_balance','Attendance\ApiController@summaryReportDataFormat');
Route::post('misspunchstore','Attendance\ApiController@storemisspunch');
Route::post('misspunchstore2','Attendance\ApiController@storemisspunch2');
Route::post('outdoorstore','Attendance\ApiController@outdoorstore');
Route::post('attendancereport','Attendance\ApiController@attendancereport');
Route::post('getEmployeeLeaveBalance','Attendance\ApiController@getEmployeeLeaveBalance');
Route::get('leavetype','Attendance\ApiController@leavetype');
Route::post('applyForTotalNumberOfDays','Attendance\ApiController@applyForTotalNumberOfDays');
Route::post('applyleavestore','Attendance\ApiController@applyleavestore');
Route::post('employeeLeaveReport','Attendance\ApiController@employeeLeaveReport');
Route::post('summaryReport','Attendance\ApiController@summaryReportDataFormat');
Route::post('updateemp','Attendance\ApiController@updateemp');
Route::post('approvalsuper','Attendance\ApiController@approval_supervior');
Route::post('leaveviewdetails','Attendance\ApiController@viewLDetails');
Route::post('leaveupdate','Attendance\ApiController@leaveupdate');
Route::post('missviewdetails','Attendance\ApiController@miss_viewDetails');
Route::post('outviewdetails','Attendance\ApiController@outdoor_viewDetails');
Route::post('misspunchupdate','Attendance\ApiController@misspunch_update');
Route::post('outdoorupdate','Attendance\ApiController@outdoor_update');
//Lastchange
Route::post('expense','Attendance\ApiController@expense');
Route::post('dailyvisit','Attendance\ApiController@dailyvisit');

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
