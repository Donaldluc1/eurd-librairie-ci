<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_id', 'article_id', 'quantity', 'size',
        'unit_donation_amount', 'total_amount'
    ];

    protected $casts = [
        'unit_donation_amount' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
