<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UCNApproval extends Model
{
    use HasFactory;
    protected $table = 'ucn_approval';
    protected $fillable = [
        'ucn_id',
        'user_id',
        'role',
        'status',
        'note',     //ambil dari sini ya note nya
        'action_date',
    ];
}
