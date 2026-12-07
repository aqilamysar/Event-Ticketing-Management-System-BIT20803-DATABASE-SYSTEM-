<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'USER';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    protected $guarded = [];

    // Bagitahu Laravel lajur kata laluan ialah 'password_hash', bukan 'password'
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}