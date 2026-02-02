<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyMaster extends Model
{
    protected $table = 'company_master';
    protected $primaryKey = 'company_id';

    protected $fillable = [
        'company_id','company_name','company_address','company_phone','company_email','company_GST','company_logo','status','earnleave_config','casualleave_config','comoff_config','double_approval','employee_limit'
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
