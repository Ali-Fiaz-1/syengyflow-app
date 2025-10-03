<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'expires_at'];

    protected static function boot()
    {
        parent::boot();

        // Automatically delete expired posts daily
        static::addGlobalScope('not_expired', function ($builder) {
            $builder->where('expires_at', '>', now());
        });
    }
}