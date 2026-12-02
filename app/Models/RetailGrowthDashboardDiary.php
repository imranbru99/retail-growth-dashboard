<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailGrowthDashboardDiary extends Model
{
    protected $table = 'b0069_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'entry_body', 'attachment_ref', 'cost_impact'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
