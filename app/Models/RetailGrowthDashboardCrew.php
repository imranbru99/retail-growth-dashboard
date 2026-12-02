<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailGrowthDashboardCrew extends Model
{
    protected $table = 'b0069_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hours_week', 'station_name', 'badge_code', 'crew_note'];

    protected $casts = [];
}
