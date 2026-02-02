<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Employee; // if Employee model is under same namespace


class Employee_Earn extends Model
{
    protected $table = 'employee_earn';
    protected $primaryKey = 'earn_leave_rule_id';

    protected $fillable = [
        'earn_leave_rule_id', 'employee_id','balance'
    ];
	
	
	 public function employee()
    {
    return $this->belongsTo(Employee::class, 'employee_id')->where('status', 1);
    }
}
