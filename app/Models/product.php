<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    use HasFactory;
    protected $fillable =[

        'id',
        'name',
        'description' ,
        'SKU',
        'category_id',
        'inventory_id',
        'price',
        'discount_id',
        'created_at',
        'updated_at',
        'image',
        'product_list'

    ];

    public function category()
    {
        return $this->belongsTo(product_category::class, 'category_id');
    }
}
