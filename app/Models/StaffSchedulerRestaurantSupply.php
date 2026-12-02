<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerRestaurantSupply extends Model
{
    protected $table = 'b0089_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'next_delivery', 'preferred', 'quality_ok', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
