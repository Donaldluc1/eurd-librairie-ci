<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'image', 'images', 'donation_amount',
        'stock', 'is_available', 'type', 'category_id', 'group_id', 'sizes',
        'isbn', 'author', 'pages'
    ];

    protected $casts = [
        'images' => 'array',
        'sizes' => 'array',
        'donation_amount' => 'decimal:2',
        'is_available' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function donationItems()
    {
        return $this->hasMany(DonationItem::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    // CORRECTION : Accesseur pour l'image principale
    protected function mainImage(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->image) {
                    return Storage::url($this->image);
                }
                if ($this->images && count($this->images) > 0) {
                    return Storage::url($this->images[0]);
                }
                return '/images/placeholder.jpg';
            }
        );
    }

    protected function isBook(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->type === 'livre'
        );
    }

    protected function isUniform(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->type === 'uniforme'
        );
    }
}
