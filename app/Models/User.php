<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;
    protected $fillable = ['username', 'nama_lengkap', 'email', 'password'];

    public function upcnRoles()
    {
        return $this->belongsToMany(UpcnRole::class, 'upcn_role_user', 'user_id', 'upcn_role_id');
    }
}