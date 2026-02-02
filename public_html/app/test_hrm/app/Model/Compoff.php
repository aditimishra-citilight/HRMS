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
	
	
}
