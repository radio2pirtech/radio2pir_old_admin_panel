<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreBanner extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'store_banners';

    protected $guarded = ['id'];

    protected $appends = ['image_with_url'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function getImageWithUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('storage/banners/' . $this->image))) {
            return asset('storage/banners/' . $this->image);
        }

        return asset('images/store_images/radio_image7.webp');
    }
}
