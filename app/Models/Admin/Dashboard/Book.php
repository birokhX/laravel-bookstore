<?php

namespace App\Models\Admin\Dashboard;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;
    protected $fillable = ['title', 'author', 'isbn', 'price', 'stock', 'description', 'picture'];
}
