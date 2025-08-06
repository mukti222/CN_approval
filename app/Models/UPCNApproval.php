<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UPCNApproval extends Model
{
    use HasFactory;

    protected $table = 'upcn_approval';
    protected $fillable = [
        'upcn_id',
        'user_id',
        'role',
        'status',
        'note',
        'action_date',
    ];
}
