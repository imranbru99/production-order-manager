<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionOrderManagerCash extends Model
{
    protected $table = 'b0151_cash';

    protected $fillable = ['money_title', 'paid_amount', 'money_state', 'reference_code', 'receipt_sent', 'currency_code'];

    protected $casts = ['paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
