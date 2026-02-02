<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Employee_Earn_Leave extends Model
{
    protected $table = 'employee_earn_leave';
    protected $primaryKey = 'earn_leave_rule_id';

    protected $fillable = [
        'earn_leave_rule_id', 'employee_id','day_of_earn_leave'
    ];
	
	public function get_sub_category($category_id){
        $query = $this->db->get_where('employee_earn', array('subcategory_category_id' => $category_id));
        return $query;
    }
}
