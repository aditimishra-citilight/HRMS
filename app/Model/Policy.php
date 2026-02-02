<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $table = 'policy';
    protected $primaryKey = 'notice_id';

    protected $fillable = [
        'notice_id', 'title','description','status','created_by','updated_by','publish_date','attach_file','company_id'
    ];

    public function createdBy(){
        return $this->belongsTo(Employee::class,'created_by');
    }
}
