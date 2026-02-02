<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class UserToken extends Model
{
    protected $table = 'user_token';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id', 'userid','userid'
    ];

    // public function createdBy(){
    //     return $this->belongsTo(Employee::class,'created_by');
    // }
}
