<?php

Route::group(['middleware' => ['preventbackbutton','auth']], function(){

Route::group(['prefix' => 'subscription'], function () {
    Route::get('/',['as' => 'subscription.index', 'uses'=>'Pricing\PricingController@index']);
   
    
});


});
