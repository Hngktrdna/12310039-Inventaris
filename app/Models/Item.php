<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['category_id', 'name', 'total', 'repair'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function lendings()
    {
        return $this->hasMany(Lending::class, 'item_id');
    }

    // Avail = total - repair - yang lagi dipinjam
    public function getAvailableAttribute(): int
    {
        $lent = $this->lendings()->whereNull('return_date')->sum('total');
        return $this->total - $this->repair - $lent;
    }

    // Yang lagi dipinjam (total yang belum dikembalikan)
    public function getLendingTotalAttribute(): int
    {
        return $this->lendings()->whereNull('return_date')->sum('total');
    }
}
