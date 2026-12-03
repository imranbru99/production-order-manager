<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionOrderManagerDiary extends Model
{
    protected $table = 'b0151_diary';

    protected $fillable = ['owner_name', 'attachment_ref', 'minutes_spent', 'next_step', 'happened_on', 'happened_at'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
