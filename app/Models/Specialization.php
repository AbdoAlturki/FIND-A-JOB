<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialization extends Model
{
    use HasFactory;
    protected $fillable = [
        'specialization_name',
    ];


    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'specialization_id', 'id');
    }
}
