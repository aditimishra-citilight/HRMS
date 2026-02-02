<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $table = 'transaction';
    protected $primaryKey = 'trans_id';

    protected $fillable = [
        'trans_id','package_name','amount','noofuser','sub_plan','razorpaytrans_id','orderid','method','status','razor_created','created_at','company_id'
    ];
    // public function employee(){
    //     return $this->belongsTo(Employee::class,'user_id')->withDefault(
    //       [
    //         'employee_id' => 0,
    //         'user_id' => 0,
    //         'department_id' => 0,
    //         'email'=>'unknown email',
    //         'first_name'=>'unknown',
    //         'last_name'=>'unknown last name'

    //       ]
    //     );
    // }

}
