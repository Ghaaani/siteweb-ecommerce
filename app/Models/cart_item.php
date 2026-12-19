<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\CartSession;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class cart_item extends Model
{
    use HasFactory;

    protected $hidden = ['cart_key'];

    protected static function booted(): void
    {
        // The cart page, header counters, JSON actions and checkout share this boundary.
        static::addGlobalScope('active_cart', function (Builder $query) {
            $query->where($query->getModel()->qualifyColumn('cart_key'), CartSession::key());
        });

        static::creating(function (self $item) {
            $item->cart_key = CartSession::key();
        });
    }

    protected $fillable = [
        'product_id',
        'name',
        'prix',
        'quantity',
    ];

    protected $appends = ['image', 'line_total'];

    public function product()
    {
        return $this->belongsTo(product::class, 'product_id');
    }

    /**
     * The product image, so JSON payloads carry a usable image path.
     */
    public function getImageAttribute()
    {
        return $this->product?->image;
    }

    /**
     * Price multiplied by quantity.
     */
    public function getLineTotalAttribute()
    {
        return round((float) $this->prix * (int) $this->quantity, 2);
    }
}
