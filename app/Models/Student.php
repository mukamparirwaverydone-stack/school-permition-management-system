<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $primaryKey = 'student_id';

    protected $fillable = [
        'stu_firstName',
        'stu_lastName',
        'trade',
        'class_name',
        'level',
    ];

    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class, 'student_id', 'student_id');
    }
}
