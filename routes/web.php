<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'User\LoginController@index');
Route::get('/{slug}/login', 'User\LoginController@dynamiclogin');
Route::get('/admin', 'User\AdminController@index');
Route::post('login', 'User\LoginController@Auth');
Route::post('login_dynamic', 'User\LoginController@Auth_user');

Route::post('adminlogin', 'User\AdminController@Auth');
Route::get('admindashboard', 'Superadmin\AdminController@index');
#Route::get('addcompnay', 'Superadmin\AdminController@index');
Route::get('mail', 'User\HomeController@mail');
// Temporary: remove after fixing new-server login. Visit /login_debug (no auth) to compare env/session.
Route::get('login_debug', function () {
    $sessionPath = storage_path('framework/sessions');
    $writable = is_dir($sessionPath) && is_writable($sessionPath);
    $sampleUser = \App\User::select('user_name', 'status')->first();
    return response()->json([
        'session_driver' => config('session.driver'),
        'session_path_writable' => $writable,
        'app_key_set' => !empty(config('app.key')),
        'sample_user_in_db' => $sampleUser ? ['user_name' => $sampleUser->user_name, 'status' => $sampleUser->status] : null,
    ], 200, ['Content-Type' => 'application/json'], JSON_PRETTY_PRINT);
});

Route::group(['middleware' => ['preventbackbutton','auth']], function(){

    Route::get('dashboard', 'User\HomeController@index');
    Route::get('chart', 'User\HomeController@chart');
    Route::get('absentdata', 'User\HomeController@absentdata');
    Route::get('presentdata', 'User\HomeController@presentdata');


    Route::get('profile', 'User\HomeController@profile');
    Route::get('myteam', 'User\HomeController@myteam');
    Route::get('/{slug}/logout', 'User\LoginController@logout_dynamic');
    Route::get('logout', 'User\LoginController@logout');
    Route::get('adminlogout', 'User\AdminController@logout');
    
    Route::resource('user','User\UserController',['parameters'=> ['user'=>'user_id']]);
    Route::resource('userRole','User\RoleController',['parameters'=> ['userRole'=>'role_id']]);
    Route::resource('rolePermission','User\RolePermissionController',['parameters'=> ['rolePermission'=>'id']]);
    Route::post('rolePermission/get_all_menu', 'User\RolePermissionController@getAllMenu');
    Route::resource('changePassword','User\ChangePasswordController',['parameters'=> ['changePassword'=>'id']]);
Route::get('resetPassword', 'User\ResetPasswordController@index')->name('resetPassword.index');
Route::put('resetPassword', 'User\ResetPasswordController@update')->name('resetPassword.update'); // <- No parameter
	Route::get('sendbasicemail','MailController@sendMail');
	Route::get('sendmail','MailController@mail');
Route::post('send','sendController@send');

 Route::get('laravel-send-email', 'EmailController@sendEMail');
 Route::get('getemail', 'MailController@getcmyemail');
 Route::group(['prefix' => 'expsnsevisit'], function () {
    Route::get('/expense',['as' => 'expsnsevisit.expense', 'uses'=>'Expensevisit\ExpenseandVisitController@ExpenseReport']);
    Route::post('/expense',['as' => 'expsnsevisit.expense', 'uses'=>'Expensevisit\ExpenseandVisitController@ExpenseReport']);
    Route::get('/dailyvisit',['as' => 'expsnsevisit.dailyvisit', 'uses'=>'Expensevisit\ExpenseandVisitController@dailyvisit']);
    Route::post('/dailyvisit',['as' => 'expsnsevisit.dailyvisit', 'uses'=>'Expensevisit\ExpenseandVisitController@dailyvisit']);
});

});
Route::group(['prefix' => 'superadmin'], function () {
 #   Route::get('admindashboard', 'Superadmin\AdminController@index');
    Route::get('/admindashboard',['as' => 'superadmin.admindashboard', 'uses'=>'Superadmin\AdminController@index']);
    Route::get('/create',['as' => 'superadmin.create', 'uses'=>'Superadmin\AdminController@create']);
    Route::post('/store',['as' => 'superadmin.store', 'uses'=>'Superadmin\AdminController@store']);
    Route::post('/update',['as' => 'superadmin.update', 'uses'=>'Superadmin\AdminController@update']);
    Route::get('/{superadmin}/edit',['as'=>'superadmin.edit','uses'=>'Superadmin\AdminController@edit']);
    });
    
    Route::group(['prefix' => 'payment'], function () {
        Route::get('/',['as' => 'payment.index', 'uses'=>'RazorpayController@index']);
        Route::get('/price',['as' => 'payment.prcing', 'uses'=>'RazorpayController@prcing']);
        Route::post('dopayment',['as' => 'payment.dopayment', 'uses'=>'RazorpayController@dopayment']);
        Route::post('store','RazorpayController@store');
        Route::post('verify_email','RazorpayController@verify_email');
        Route::post('verifyuser',['as' => 'payment.verify_email', 'uses'=>'RazorpayController@verify_email']);
        Route::post('login',['as' => 'payment.login', 'uses'=>'RazorpayController@Auth']);
        Route::get('dashboard',['as' => 'payment.dashboard', 'uses'=>'RazorpayController@dashboard']);
        Route::post('orderapi',['as' => 'payment.orderapi', 'uses'=>'RazorpayController@orderapi']);
        Route::post('add_user',['as' => 'payment.add_user', 'uses'=>'RazorpayController@add_user']);
        Route::post('delete_user',['as' => 'payment.delete_user', 'uses'=>'RazorpayController@delete_user']);
        Route::post('dopayment_recurring',['as' => 'payment.dopayment_recurring', 'uses'=>'RazorpayController@dopayment_recurring']);
        Route::get('addcmy',['as' => 'payment.create_cmy', 'uses'=>'RazorpayController@create_cmy']);
        Route::get('{payment}/editcmy',['as' => 'payment.editcmy', 'uses'=>'RazorpayController@editcmy']);
        Route::post('add_store',['as' => 'payment.add_store', 'uses'=>'RazorpayController@add_store']);
        Route::post('update',['as' => 'payment.update', 'uses'=>'RazorpayController@update']);
        Route::get('recurring',['as' => 'payment.recurringhistroy', 'uses'=>'RazorpayController@recurringhistroy']);
        Route::get('transaction',['as' => 'payment.transaction', 'uses'=>'RazorpayController@transctionhistroy']);

        Route::post('transaction',['as' => 'payment.transaction', 'uses'=>'RazorpayController@transctionhistroy']);
        Route::get('{payment}/viewinvoice',['as' => 'payment.viewinvoice', 'uses'=>'RazorpayController@viewinvoice']);
        Route::get('clogout',['as' => 'payment.clogout', 'uses'=>'RazorpayController@logout']);
        Route::get('privacypolicy',['as' => 'payment.privacypolicy', 'uses'=>'RazorpayController@privacy']);
        Route::get('termsandcondition',['as' => 'payment.terms', 'uses'=>'RazorpayController@terms']);
        Route::get('aboutus',['as' => 'payment.privacypolicy', 'uses'=>'RazorpayController@about']);
        Route::get('contact',['as' => 'payment.privacypolicy', 'uses'=>'RazorpayController@contact']);
        Route::get('cancellationandrefund',['as' => 'payment.privacypolicy', 'uses'=>'RazorpayController@cancellation']);
        Route::get('paymentdetails/{amount}/{access_code}/{encRequest}/{order_id}',['as' => 'payment.paymentdetails', 'uses'=>'RazorpayController@paymentdetails']);
        Route::post('requestccavenue',['as' => 'payment.requestccavenue', 'uses'=>'RazorpayController@requestccavenue']);
        Route::post('paymentstatus',['as' => 'payment.paymentsuccessful', 'uses'=>'RazorpayController@paymentsuccessful']);
        Route::get('paymentstatus',['as' => 'payment.paymentsuccessful', 'uses'=>'RazorpayController@paymentsuccessful']);
        Route::get('failedpayment',['as' => 'payment.paymentfailed', 'uses'=>'RazorpayController@paymentfailed']);
        Route::post('paymentrecuuring',['as' => 'payment.paymentrecuuring', 'uses'=>'RazorpayController@paymentrecuuring']);
        Route::post('requestccavenuerecurring',['as' => 'payment.requestccavenuerecurring', 'uses'=>'RazorpayController@requestccavenuerecurring']);
        Route::get('upgrades',['as' => 'payment.upgrades', 'uses'=>'RazorpayController@upgrades']);




    
       // Route::post('dopayment', 'RazorpayController@dopayment')->name('dopayment');
    
    });
Route::get('local/{language}',function($language){

     session(['my_locale' => $language]);

     return redirect()->back();
});

