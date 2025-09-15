<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'full_name', 'description', 'color'];

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
