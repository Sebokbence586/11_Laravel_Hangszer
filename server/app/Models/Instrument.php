<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
        public $timestamps = false;
    /** @use HasFactory<\Database\Factories\InstrumentFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'brand',
        'price',
        'quantity',
    ];

    protected $hidden =[
        'personName',
        'zipcode'
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'price' => 'integer',
            'dob' => 'date'
        ];
    }
}
