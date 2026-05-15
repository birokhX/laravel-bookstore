<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id',
        'mobile',
        'avatar',
        'address',
        'birth_date',
        'gender',
        'last_login_at',
        'email_verified_at',
        'mobile_verified_at'
    ];
    public function user()
    {
        $this->belongsTo(User::class);
    }
}
