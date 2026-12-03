<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionOrderManagerCrew extends Model
{
    protected $table = 'b0151_crew';

    protected $fillable = ['crew_name', 'active_crew', 'overtime_ok', 'badge_code', 'crew_note', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
