<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Illuminate\Contracts\Auth\Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Model implements Authenticatable, JWTSubject
{
    use HasFactory, AuthenticatableTrait;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id','name','email','phone','password','status','email_verified_at','last_login_at'
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    // JWTSubject
    public function getJWTIdentifier(){ return $this->getKey(); }
    public function getJWTCustomClaims(){ return []; }

    // relations (if you created them)

    public function roles(){ return $this->belongsToMany(Role::class, 'user_role'); }
    public function permissions(){ return $this->roles->map->permissions->flatten()->unique('id'); }
}
