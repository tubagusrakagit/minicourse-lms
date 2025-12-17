<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'title',
        'slug',
        'description',
        'price',
        'access_type',
        'thumbnail',
    ];

    // Relasi: Course milik satu User (Teacher)
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
    public function modules()
    {
        return $this->hasMany(CourseModule::class);
    }
}