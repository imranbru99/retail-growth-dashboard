<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailGrowthDashboardCash extends Model
{
    protected $table = 'b0069_cash';

    protected $fillable = ['money_title', 'issued_on', 'tax_amount', 'paid_amount', 'currency_code', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
