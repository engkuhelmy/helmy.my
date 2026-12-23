<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = ['quote', 'description', 'link_label', 'link_url', 'sort_order'];
}
