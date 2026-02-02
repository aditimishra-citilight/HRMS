<?php

Route::group(['middleware' => ['preventbackbutton','auth']], function(){

    Route::group(['prefix' => 'workShift'], function () {
        Route::get('/',['as' => 'workShift.index', 'uses'=>'Attendance\WorkShiftController@index']);
        Route::get('/create',['as' => 'workShift.create', 'uses'=>'Attendance\WorkShiftController@create']);
        Route::post('/store',['as' => 'workShift.store', 'uses'=>'Attendance\WorkShiftController@store']);
        Route::get('/{workShift}/edit',['as'=>'workShift.edit','uses'=>'Attendance\WorkShiftController@edit']);
        Route::put('/{workShift}',['as' => 'workShift.update', 'uses'=>'Attendance\WorkShiftController@update']);
        Route::delete('/{workShift}/delete',['as'=>'workShift.delete','uses'=>'Attendance\WorkShiftController@destroy']);
    });
    Route::group(['prefix' => 'weekly'], function () {
        Route::get('/',['as' => 'weekly.index', 'uses'=>'Attendance\WeeklyOffController@index']);
        Route::get('/create',['as' => 'weekly.create', 'uses'=>'Attendance\WeeklyOffController@create']);
        Route::post('/store',['as' => 'weekly.store', 'uses'=>'Attendance\WeeklyOffController@store']);
        Route::get('/{weekly}/edit',['as' => 'weekly.edit', 'uses'=>'Attendance\WeeklyOffController@edit']);
        Route::put('/{weekly}',['as' => 'weekly.update', 'uses'=>'Attendance\WeeklyOffController@update']);

        
    });
    Route::group(['prefix' => 'payroll'], function () {
        Route::get('/',['as' => 'payroll.index', 'uses'=>'Attendance\PayrollcmyController@index']);
        Route::get('/create',['as' => 'payroll.create', 'uses'=>'Attendance\PayrollcmyController@create']);
        Route::post('/store',['as' => 'payroll.store', 'uses'=>'Attendance\PayrollcmyController@store']);
        Route::get('/{payroll}/edit',['as' => 'payroll.edit', 'uses'=>'Attendance\PayrollcmyController@edit']);
        Route::put('/{payroll}',['as' => 'payroll.update', 'uses'=>'Attendance\PayrollcmyController@update']);

        
    });
    Route::get('dailyAttendance',['as' => 'dailyAttendance.dailyAttendance', 'uses'=>'Attendance\AttendanceReportController@dailyAttendance']);
    Route::post('dailyAttendance',['as' => 'dailyAttendance.dailyAttendance', 'uses'=>'Attendance\AttendanceReportController@dailyAttendance']);
    Route::get('monthlyAttendance',['as' => 'monthlyAttendance.monthlyAttendance', 'uses'=>'Attendance\AttendanceReportController@monthlyAttendance']);
    Route::post('monthlyAttendance',['as' => 'monthlyAttendance.monthlyAttendance', 'uses'=>'Attendance\AttendanceReportController@monthlyAttendance']);

    Route::get('myAttendanceReport',['as' => 'myAttendanceReport.myAttendanceReport', 'uses'=>'Attendance\AttendanceReportController@myAttendanceReport']);
    Route::post('myAttendanceReport',['as' => 'myAttendanceReport.myAttendanceReport', 'uses'=>'Attendance\AttendanceReportController@myAttendanceReport']);

    Route::get('attendanceSummaryReport',['as' => 'attendanceSummaryReport.attendanceSummaryReport', 'uses'=>'Attendance\AttendanceReportController@attendanceSummaryReport']);
    Route::post('attendanceSummaryReport',['as' => 'attendanceSummaryReport.attendanceSummaryReport', 'uses'=>'Attendance\AttendanceReportController@attendanceSummaryReport']);
    Route::get('attendancetotalSummaryReport',['as' => 'attendanceSummaryReport.attendancetotalSummaryReport', 'uses'=>'Attendance\AttendanceReportController@attendancetotalSummaryReport']);
    Route::post('attendancetotalSummaryReport',['as' => 'attendanceSummaryReport.attendancetotalSummaryReport', 'uses'=>'Attendance\AttendanceReportController@attendancetotalSummaryReport']);
	 Route::get('PaySummaryReport',['as' => 'paySummaryReport.PayregisterReport', 'uses'=>'Attendance\AttendanceReportController@PayregisterReport']);
	  Route::post('PaySummaryReport',['as' => 'paySummaryReport.PayregisterReport', 'uses'=>'Attendance\AttendanceReportController@PayregisterReport']);
	    Route::get('PaySummaryReportFormat/{month}/{employee_id}',['as' => 'paySummaryReport.Payregisterformat', 'uses'=>'Attendance\AttendanceReportController@Payregisterformat']);
		   Route::get('PayslipReport',['as' => 'paySummaryReport.PayregisterempReport', 'uses'=>'Attendance\AttendanceReportController@PayregisterempReport']);
	  Route::post('PayslipReport',['as' => 'paySummaryReport.PayregisterempReport', 'uses'=>'Attendance\AttendanceReportController@PayregisterempReport']);

    Route::get('manualAttendance',['as' => 'manualAttendance.manualAttendance', 'uses'=>'Attendance\ManualAttendanceController@manualAttendance']);

    Route::get('manualAttendance/filter',['as' => 'manualAttendance.filter', 'uses'=>'Attendance\ManualAttendanceController@filterData']);
    Route::post('manualAttendanceStore',['as' => 'manualAttendance.store', 'uses'=>'Attendance\ManualAttendanceController@store']);

    Route::get('downloadDailyAttendance/{id}','Attendance\AttendanceReportController@downloadDailyAttendance');
    Route::get('downloadMonthlyAttendance','Attendance\AttendanceReportController@downloadMonthlyAttendance');
    Route::get('downloadMyAttendance','Attendance\AttendanceReportController@downloadMyAttendance');
    Route::get('downloadAttendanceSummaryReport/{date}','Attendance\AttendanceReportController@downloadAttendanceSummaryReport');
    
    Route::get('weblogin',['as' => 'MissPunchAttendanceController.weblogin', 'uses'=>'Attendance\MissPunchAttendanceController@weblogin']);

    Route::group(['prefix' => 'misspunch'], function () {
    Route::get('/',['as' => 'misspunch', 'uses'=>'Attendance\MisspunchApplicationController@misspunch']);
    Route::get('application', ['as' => 'misspunch.application','uses'=> 'Attendance\MisspunchApplicationController@application']);
    Route::get('/create',['as' => 'misspunch.create', 'uses'=>'Attendance\MisspunchApplicationController@create']);
    Route::get('/{application}/viewDetails',['as'=>'misspunchapplication.viewDetails','uses'=>'Attendance\MisspunchApplicationController@viewDetails']);
    Route::put('/{misspunchapplication}',['as' => 'misspunchapplication.update', 'uses'=>'Attendance\MisspunchApplicationController@update']);
    Route::post('/store',['as' => 'misspunch.store', 'uses'=>'Attendance\MisspunchApplicationController@store']);
    Route::get('misspunchreport',['as' => 'misspunch.MisspunchReport', 'uses'=>'Attendance\MisspunchApplicationController@MisspunchReport']);
    Route::post('misspunchreport',['as' => 'misspunch.MisspunchReport', 'uses'=>'Attendance\MisspunchApplicationController@MisspunchReport']);

});
Route::group(['prefix' => 'outdoor'], function () {
    Route::get('/',['as' => 'outdoor.misspunch', 'uses'=>'Attendance\OutdoordutyController@misspunch']);
    Route::get('outdoorapplication', ['as' => 'outdoor.outdoorapplication','uses'=> 'Attendance\OutdoordutyController@misspunchapplication']);
    Route::get('/create',['as' => 'outdoor.create', 'uses'=>'Attendance\OutdoordutyController@create']);
    Route::post('/store',['as' => 'outdoor.store', 'uses'=>'Attendance\OutdoordutyController@store']);
    Route::get('/{outdoorapplication}/viewDetails',['as'=>'outdoorapplication.viewDetails','uses'=>'Attendance\OutdoordutyController@viewDetails']);
    Route::put('/{outdoorapplication}',['as' => 'outdoorapplication.update', 'uses'=>'Attendance\OutdoordutyController@update']);
    Route::get('outdoorreport',['as' => 'outdoor.OutdoorReport', 'uses'=>'Attendance\OutdoordutyController@OutdoorReport']);
    Route::post('outdoorreport',['as' => 'outdoor.OutdoorReport', 'uses'=>'Attendance\OutdoordutyController@OutdoorReport']);
});

Route::group(['prefix' => 'selifeattendance'], function () {
    Route::get('/',['as' => 'selifeattendance.application', 'uses'=>'Attendance\AttendanceselfieController@approvalapplication']);
    
    Route::get('update/{id}/{status}',['as' => 'selifeattendance.update', 'uses'=>'Attendance\AttendanceselfieController@update']);
    Route::get('/selfieindex',['as' => 'selifeattendance.selfieindex', 'uses'=>'Attendance\AttendanceselfieController@selfieindex']);

    Route::get('/selfiecreate',['as' => 'selifeattendance.createselife', 'uses'=>'Attendance\AttendanceselfieController@createselife']);
    Route::get('{selifeattendance}/editselife',['as' => 'selifeattendance.editselife', 'uses'=>'Attendance\AttendanceselfieController@editselife']);
    Route::post('/storeselife',['as' => 'selifeattendance.storeselife', 'uses'=>'Attendance\AttendanceselfieController@storeselife']);
    Route::put('{selifeattendance}/updateselfie',['as' => 'selifeattendance.updateselfie', 'uses'=>'Attendance\AttendanceselfieController@updateselfie']);


});
Route::group(['prefix' => 'ODApproval'], function () {
    Route::get('/',['as' => 'ODApproval.application', 'uses'=>'Attendance\AttendanceODController@approvalapplication']);
    
    Route::get('update/{id}/{status}',['as' => 'ODApproval.update', 'uses'=>'Attendance\AttendanceODController@update']);



});
});

