<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnouncementVisitor extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'announcement_status',
        'announcement_name',
        'work_environment',
        'work_place',
        'work_details',
        'skill_experience',
        'specialization',
        'picture_path',
    ];
}
