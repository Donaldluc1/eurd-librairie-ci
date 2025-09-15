<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['session_id', 'article_id', 'quantity', 'size'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public static function getCartItems($sessionId)
    {
        return static::with('article.category', 'article.group')
            ->where('session_id', $sessionId)
            ->get();
    }

    public static function getTotalAmount($sessionId)
    {
        return static::with('article')
            ->where('session_id', $sessionId)
            ->get()
            ->sum(function ($item) {
                return $item->quantity * $item->article->donation_amount;
            });
    }
}
