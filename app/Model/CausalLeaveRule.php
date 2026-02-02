<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CausalLeaveRule extends Model
{
    protected $table = 'causal_leave_rule';
    protected $primaryKey = 'causal_leave_rule_id';

    protected $fillable = [
        'causal_leave_rule_id', 'for_month','day_of_causal_leave','company_id'
    ];
}
