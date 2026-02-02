<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recurring extends Model
{
    protected $table = 'recurring_payment';
    protected $primaryKey = 'recurring_id';

    protected $fillable = [
        'recurring_id','recurring_number','amount','date','company_id','users','status','created_at','packages_id','package_name','plan_amount','sub_plan','trans_id','orderid'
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
