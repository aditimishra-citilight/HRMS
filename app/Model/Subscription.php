<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table = 'subscription';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id', 'user_email','user_pass','company_name','name','verify','created_at','updated_at'
    ];

   
}
