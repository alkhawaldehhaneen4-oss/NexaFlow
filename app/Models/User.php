<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = true;

    protected $fillable = [
        'student_id',
        'password_hash',
        'user_type', 
    ];

    protected $hidden = [
        'password_hash',
    ];
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
    public function isStudent(): bool
    {
        return $this->user_type === 'student';
    }
    public function isSupervisor(): bool
    {
        return $this->user_type === 'supervisor';
    }
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}
