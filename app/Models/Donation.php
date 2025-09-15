<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'donor_name', 'donor_email', 'donor_phone',
        'total_amount', 'status', 'confirmed_at', 'notes', 'user_id'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'confirmed_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(DonationItem::class);
    }

    public function generateReference()
    {
        return 'DON-' . strtoupper(uniqid());
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($donation) {
            if (!$donation->reference) {
                $donation->reference = $donation->generateReference();
            }
        });
    }
}
