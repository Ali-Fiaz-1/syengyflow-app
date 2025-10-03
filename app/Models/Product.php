<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // ✅ Step 2: Define the table name
    protected $table = 'products';
    protected $fillable = ['name'];
}
