<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    protected $fillable = ['item_id', 'total', 'borrower_name', 'notes', 'date', 'return_date', 'edited_by', 'returned_by'];

    protected $casts = ['date' => 'date', 'return_date' => 'date'];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }

    public function returnedBy()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }
}
