<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job_sekeer extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'User_id',
        'Order_count',
        'Health_status',
        'Disability_type',
        
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'job_seeker_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
