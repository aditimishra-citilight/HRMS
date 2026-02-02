<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Employee_Earn extends Model
{
    protected $table = 'employee_earn';
    protected $primaryKey = 'earn_leave_rule_id';

    protected $fillable = [
        'earn_leave_rule_id', 'employee_id','balance'
    ];
	
	
}
