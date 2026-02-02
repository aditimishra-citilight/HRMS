<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SalaryDetailSave extends Model
{
    protected $table = 'salary_page';
    protected $primaryKey = 'salary_details_id';

    protected $fillable = [
        'salary_details_id', 'employee_id','month_of_salary','basic_salary','Conveyance','education_allowance','special_allowance','car_Maintenance_allowance','hra','uniform_allowance','medical_allowance','provident_fund','esic','labour_welfare_fund','provident_fund_d','esic_d','labour_welfare_fund_d','total_allowance','total_deduction','total_late','total_late_amount','total_absence',
        'total_absence_amount','overtime_rate','total_over_time_hour','total_overtime_amount','total_present','total_leave','total_working_days','tax','gross_salary','ctc',
        'comment','status','created_by','updated_by','payment_method','action','hourly_rate','taxable_salary','per_day_salary','net_pay','working_hour','mobile_internet_allowance','designation','from_date','to_date','bonus'
    ];

    public function employee(){
        return $this->belongsTo(Employee::class,'employee_id');
    }

    public function payGrade(){
        return $this->belongsTo(PayGrade::class,'pay_grade_id');
    }

    public function hourlySalaries(){
        return $this->belongsTo(HourlySalary::class,'hourly_salaries_id');
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id');
    }

    public function designation(){
        return $this->belongsTo(Designation::class,'designation_id');
    }
}
