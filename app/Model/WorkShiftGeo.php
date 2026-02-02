<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkShiftGeo extends Model
{
    protected $table = 'shift_geo';
    protected $primaryKey = 'id';

    protected $fillable = [
        'shift_id', 'latitude','longitude','range_km'
    ];

    public function shift(){
        return $this->belongsTo(WorkShift::class,'shift_id');
    }
}
