<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailGrowthDashboardSupply extends Model
{
    protected $table = 'b0069_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'contact_name', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = [];
}
