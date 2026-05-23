<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'Job_seeker_id',
        'Company_id',
        'Admin_id',
        'File_name',
        'File_type',
        'File_details',
        
    ];
}
