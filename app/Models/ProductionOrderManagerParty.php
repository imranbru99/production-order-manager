<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionOrderManagerParty extends Model
{
    protected $table = 'b0151_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'since_on', 'channel_name', 'money_amount'];

    protected $casts = ['since_on' => 'date', 'money_amount' => 'decimal:2'];
}
