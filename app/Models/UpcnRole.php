<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpcnRole extends Model
{
    use HasFactory;
    protected $fillable = ['role'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'upcn_role_user', 'upcn_role_id', 'user_id');
    }
}
