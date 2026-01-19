<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FertilizerLog extends Model
{
    protected $fillable = [
        'crop_id',
        'fertilizer_name',
        'purpose',
        'quantity',
        'applied_date',
        'notes'
    ];

    public function crop()
    {
        return $this->belongsTo(Crop::class);
    }
}
