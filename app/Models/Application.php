<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
class Application extends Model
{
    protected $fillable = ['user_id', 'category_id', 'name', 'text', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}