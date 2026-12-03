<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionOrderManagerSupply extends Model
{
    protected $table = 'b0151_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'lead_days', 'preferred', 'currency_code'];

    protected $casts = ['preferred' => 'boolean'];
}
