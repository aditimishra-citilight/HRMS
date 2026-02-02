<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $table = 'employee';
    protected $primaryKey = 'employee_id';
    protected $fillable = [
        'employee_id','user_id','finger_id','department_id','designation_id','branch_id','supervisor_id','work_shift_id','email','first_name',
        'last_name','date_of_birth','date_of_joining','date_of_leaving','gender','marital_status',
        'photo','address','emergency_contacts','emergencycontactperson','phone','account_number','bank_name','ifsc_code','pan_number','aadhar_number','epfo_number','uan_number','esic_umber','fathername','mothername','spousename','location','peraddress','status','created_by','updated_by','religion','pay_grade_id','hourly_salaries_id','emp_code','remote','company_id'
    ];

    public function userName(){
        return $this->belongsTo(User::class,'user_id');
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id');
    }

    public function designation(){
        return $this->belongsTo(Designation::class,'designation_id');
    }

    public function branch(){
        return $this->belongsTo(Branch::class,'branch_id');
    }

    public function payGrade(){
        return $this->belongsTo(PayGrade::class,'pay_grade_id');
    }

    public function supervisor(){
        return $this->belongsTo(Employee::class,'supervisor_id');
    }

    public function role(){
        return $this->belongsTo(Role::class,'role_id');
    }

    public function hourlySalaries(){
        return $this->belongsTo(HourlySalary::class,'hourly_salaries_id');
    }
 public function earnLeave()
    {
        return $this->hasOne(Employee_Earn::class, 'employee_id', 'employee_id');
    }
}
