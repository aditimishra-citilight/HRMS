<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Multiplelogin extends Model
{
    protected $table = 'device';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','userid','company_id'
    ];
    public function employee(){
        return $this->belongsTo(Employee::class,'user_id')->withDefault(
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
