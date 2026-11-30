<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    // Tambahkan baris ini
    protected $fillable = [
        'title',
        'content',
        'image',
    ];
}