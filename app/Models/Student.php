<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'student_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'student_id',
        'full_name',
        'email',
        'college',
        'major',
        'phone',
    ];

   
    public function user()
    {
        return $this->hasOne(User::class, 'student_id', 'student_id');
    }
}


