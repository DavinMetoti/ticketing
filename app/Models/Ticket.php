<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'title',
        'description',
        'stage_id',
        'product_id',
        'level',
    ];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
