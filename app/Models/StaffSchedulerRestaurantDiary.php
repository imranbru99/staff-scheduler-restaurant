<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerRestaurantDiary extends Model
{
    protected $table = 'b0089_diary';

    protected $fillable = ['entry_title', 'owner_name', 'severity', 'witness_name', 'cost_impact', 'next_step'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
