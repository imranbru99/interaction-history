<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Touch extends Model
{
    protected $table = 'touches';

    protected $fillable = ['person', 'channel', 'on_date', 'agreed'];

    protected $casts = ['on_date' => 'date'];
}
