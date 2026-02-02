<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeSelfieAttendance extends Model
{
    protected $table = 'employee_selfie';
    protected $primaryKey = 'group_id';

    protected $fillable = [
        'group_id','employee_id','company_id','groupname'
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
