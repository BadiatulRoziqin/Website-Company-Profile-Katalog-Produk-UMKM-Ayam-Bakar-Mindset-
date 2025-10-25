<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UmkmProfile extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'address',
        'phone',
        'logo',
        'vision',
        'mission',
        'history',
        'whatsapp',
        'email',
        'website',
        'instagram',
        'facebook',
        'maps_embed',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'umkm_id');
    }


    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class, 'umkm_id');
    }

    public function featuredTestimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class, 'umkm_id')->where('is_featured', true);
    }

    public function activeProducts(): HasMany
    {
        return $this->hasMany(Product::class, 'umkm_id')->where('is_active', true)->orderBy('sort_order');
    }
}
