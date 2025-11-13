<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
        public $timestamps = true;
    /** @use HasFactory<\Database\Factories\InstrumentFactory> */
    use HasFactory;

    protected $fillable = [
        'category',
        'name',
        'description',
        'picture',
        'price',
        'stock',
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
