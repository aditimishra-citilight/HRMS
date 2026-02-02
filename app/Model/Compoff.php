<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Compoff extends Model
{
    protected $table = 'compoff';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id', 'employee_id','credit','from_date','to_date','Remark'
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
}
