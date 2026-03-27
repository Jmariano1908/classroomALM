<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'moodle_course_id',
        'name',
        'shortname',
        'summary',
    ];

    protected $casts = [
        'summary' => 'array',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }


    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'subject_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }

}

