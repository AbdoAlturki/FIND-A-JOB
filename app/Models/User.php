<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Role;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Notification;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'user_name',
        'email',
        'password',
        'location',
        'phone_number',
        'date',
        'account_status',
        'picture_path',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function job_sekeer()
    {
        return $this->hasOne(Job_sekeer::class, 'user_id', 'id');
    }
    
    public function company()
    {
        return $this->hasOne(Company::class, 'user_id', 'id');
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'user_id', 'id');
    }
    
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_user_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receive_user_id');
    }
    
    public function role(){
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
