<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'started_at',
        'submitted_at',
        'score',
        'status',
        'user_id',
        'test_id',
        'application_id'
    ];

    // A test attempt belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // A test attempt belongs to a test
    public function test()
    {
        return $this->belongsTo(Test::class, 'test_id');
    }

    // A test attempt belongs to an application
    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    // A test attempt has many answers
    public function answers()
    {
        return $this->hasMany(Answer::class, 'test_attempt_id');
    }
}