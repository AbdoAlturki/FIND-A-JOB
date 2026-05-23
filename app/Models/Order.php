<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'job_seeker_id',
        'announcements_id',
        'Interview_type',
        'Order_status',
        
    ];

    public function announcement()
    {
        return $this->belongsTo(Announcement::class, 'announcement_id', 'id');
    }

    public function job_sekeer()
    {
        return $this->belongsTo(Job_sekeer::class, 'job_seeker_id', 'id');
    }
}
