<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan pengisian kolom name dan slug
  
   protected $fillable = ['name', 'slug'];

      public function products()
{
    return $this->hasMany(Product::class);
  
}
}