<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\District;

class News extends Model
{
    use HasFactory;
    protected $fillable = ['category_id', 'title', 'image', 'text', 'is_published'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
