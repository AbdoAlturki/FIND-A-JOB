<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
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

    
    public function orders()
{
    return $this->hasMany(Order::class, 'announcement_id', 'id');
}

public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function specialization()
    {
        return $this->belongsTo(Specialization::class, 'specialization_id', 'id');
    }

}
