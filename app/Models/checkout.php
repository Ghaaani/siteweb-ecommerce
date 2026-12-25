<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\CartSession;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class checkout extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $hidden = ['cart_key'];

    protected static function booted(): void
    {
        static::creating(function (self $order) {
            if ($order->user_id === null) {
                $order->cart_key = CartSession::key();
            }
        });
    }

    public function scopeForShopper(Builder $query): Builder
    {
        return $query->where(function (Builder $orders) {
            $orders->where(function (Builder $guests) {
                $guests->whereNull('user_id')->where('cart_key', CartSession::key());
            });
            if (auth()->check()) {
                $orders->orWhere('user_id', auth()->id());
            }
        });
    }

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'payment_method',
        'payment_status',
        'subtotal',
        'shipping',
        'total',
        'status',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function orderItems()
    {
        return $this->hasMany(order_item::class, 'checkout_id');
    }
}
