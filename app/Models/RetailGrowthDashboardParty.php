<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailGrowthDashboardParty extends Model
{
    protected $table = 'b0069_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'priority_band', 'condition_note'];

    protected $casts = ['last_visit_on' => 'date'];
}
