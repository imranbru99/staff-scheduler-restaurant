<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerRestaurantRecord extends Model
{
    protected $table = 'b0089_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'opened_on', 'due_on', 'condition_note'];

    protected $casts = ['opened_on' => 'date', 'due_on' => 'date'];
}
