<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Administrator extends Model
{
    use HasFactory;

    protected $fillable = [
        'User_id',
        'Announcement_Accepted_count',
        'Announcement_rejected_count',
        'Announcement_pending_count',
       
    ];

    
}
