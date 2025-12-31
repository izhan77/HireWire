<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable = [
        'title',
        'description',
        'duration_minutes',
        'requirements',
        'total_marks',
        'is_active',
        'admin_id',
        'test_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // A job has many tests
    public function test()
    {
        return $this->belongsTo(Test::class, 'test_id', 'id');
    }

    // A job has many applications
    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
