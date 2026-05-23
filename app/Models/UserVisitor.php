<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserVisitor extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'user_name',
        'email',
        'password',
        'location',
        'phone_number',
        'date',
        'account_status',
        'picture_path'
    ];
}
