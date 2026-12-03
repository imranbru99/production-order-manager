<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionOrderManagerRecord extends Model
{
    protected $table = 'b0151_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'qty_scrap', 'renewal_on', 'source_name'];

    protected $casts = ['renewal_on' => 'date'];
}
