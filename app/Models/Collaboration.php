<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collaboration extends Model
{
    protected $fillable = ['name', 'type', 'subtitle', 'logo_path', 'sort_order'];
}
