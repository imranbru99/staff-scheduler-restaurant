<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerRestaurantCash extends Model
{
    protected $table = 'b0089_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'tax_amount', 'late_fee', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
