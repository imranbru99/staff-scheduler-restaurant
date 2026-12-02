<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerRestaurantParty extends Model
{
    protected $table = 'b0089_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'reference_code', 'condition_note'];

    protected $casts = ['house_account' => 'boolean'];
}
