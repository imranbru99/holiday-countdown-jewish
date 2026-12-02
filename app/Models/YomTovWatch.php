<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YomTovWatch extends Model
{
    protected $table = 'yom_tov_watches';

    protected $fillable = ['festival_name', 'starts_on', 'city_name', 'days_left', 'ready', 'menu_gap', 'prep'];

    protected $casts = ['starts_on' => 'date', 'ready' => 'boolean'];
}
