<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class EmployeeoutdoorPunch extends Model
{
    protected $table = 'employee_outdoor';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','employee_id','finger_id','miss_punch_date','miss_punch_in_time','miss_punch_out_time','request_date','status','approve_by','reject_by','approve_date','reject_date','Location'
    ];
    public function employee(){
        return $this->belongsTo(Employee::class,'employee_id')->withDefault(
          [
            'employee_id' => 0,
            'user_id' => 0,
            'department_id' => 0,
            'email'=>'unknown email',
            'first_name'=>'unknown',
            'last_name'=>'unknown last name'

          ]
        );
    }
   

    public function approveBy(){
        return $this->belongsTo(Employee::class,'approve_by','employee_id');
       
    }
    public function department(){
        return $this->belongsTo(Employee::class,'department_id','12');
       
    }

    public function rejectBy(){
        return $this->belongsTo(Employee::class,'reject_by','employee_id');
    }

}
