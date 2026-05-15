<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'status'
    ];
    public function profile(): void
    {
        $this->hasOne(Profile::class, 'user_id', 'id');
    }
    public function setEmailAttribute($value): void
    {
        $this->attributes['email'] = strtolower($value);
    }
    // get fullname
    public function getFullnameAttribute(): string
    {
        return $this->first_name . " " . $this->last_name;
    }
}
