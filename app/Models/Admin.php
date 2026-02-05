<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// class Admin extends Model
// {
//     //
// }


use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Admin extends Authenticatable implements JWTSubject
{
    protected $fillable = [
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    // JWT: return primary key
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // JWT: custom claims
    public function getJWTCustomClaims()
    {
        return [
            'role' => 'admin'
        ];
    }
}

