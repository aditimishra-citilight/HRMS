<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeePayroll extends Model
{
    protected $table = 'employee_payroll';
    protected $primaryKey = 'payroll_id';

    protected $fillable = [
        'payroll_id','employee_id','payroll_name','company_id'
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
