<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'division_pj'];

    public function items()
    {
        return $this->hasMany(Item::class, 'category_id');
    }

    public function getTotalItemsAttribute(): int
    {
        return $this->items()->count();
    }
}
