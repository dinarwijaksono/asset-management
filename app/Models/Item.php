<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_code',
        'name',
        'serial_number',
        'purchase_date',
        'purchase_cost',
        'purchase_from',
        'notes',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
