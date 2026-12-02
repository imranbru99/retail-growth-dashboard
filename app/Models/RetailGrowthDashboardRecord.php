<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailGrowthDashboardRecord extends Model
{
    protected $table = 'b0069_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'floor_note', 'condition_note', 'sequence_no'];

    protected $casts = [];
}
