<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plot extends Model
{
    protected $fillable = ['project_id', 'plot_number', 'size', 'price', 'status'];
}
