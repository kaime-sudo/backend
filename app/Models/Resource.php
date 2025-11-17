<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Resource extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'file_url',
        'type',
        'language',
    ];

    public function scopeByLanguage($query, $lang)
    {
        return $query->where('language', $lang);
    }

    public function scopePublic($query)
    {
        return $query;
    }
}