<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_order_id',
        'total',
        'status',
        'shipping_address',
        'phone',
        'payment_method',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->user_order_id) && ! empty($order->user_id)) {
                DB::transaction(function () use ($order) {
                    $counter = DB::table('user_order_counters')
                        ->where('user_id', $order->user_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $counter) {
                        DB::table('user_order_counters')->insert([
                            'user_id' => $order->user_id,
                            'last_seq' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $seq = 1;
                    } else {
                        $seq = $counter->last_seq + 1;
                        DB::table('user_order_counters')
                            ->where('user_id', $order->user_id)
                            ->update(['last_seq' => $seq, 'updated_at' => now()]);
                    }

                    $order->user_order_id = $seq;
                });
            }
        });
    }
}
