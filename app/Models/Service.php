<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'description', 'icon', 'tags', 'sort_order'];

    public function getTagListAttribute(): array
    {
        if (! $this->tags) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->tags))));
    }
}
