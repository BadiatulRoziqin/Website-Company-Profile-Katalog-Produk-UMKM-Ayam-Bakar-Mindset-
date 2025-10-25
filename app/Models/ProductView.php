<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductView extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'ip_address',
        'user_agent',
        'viewed_at',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function recordView(Product $product, string $ipAddress, string $userAgent): void
    {
        // Only record one view per IP per day to avoid spam
        $today = now()->startOfDay();
        
        $existingView = static::where('product_id', $product->id)
            ->where('ip_address', $ipAddress)
            ->where('viewed_at', '>=', $today)
            ->exists();

        if (!$existingView) {
            static::create([
                'product_id' => $product->id,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'viewed_at' => now(),
            ]);
        }
    }
}
