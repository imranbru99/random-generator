<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RandomPick extends Model
{
    protected $table = 'random_picks';

    protected $fillable = ['list_name', 'options', 'picked', 'on_date'];

    protected $casts = ['on_date' => 'date'];
}
