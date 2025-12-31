<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'title',
        'description',
        'duration_minutes',
        'passing_score',
        'total_marks' 
    ];

    public function questions()
    {
        return $this->hasMany(Question::class, 'test_id', 'id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class, 'test_id', 'id');
    }

    // A test has many attempts
    public function test_attempts()
    {
        return $this->hasMany(TestAttempt::class, 'test_id');
    }
}
