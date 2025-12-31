<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'applied_at',
        'user_id',
        'job_id'
    ];

    protected $appends = ['test_status'];

    // An application belongs to a user (candidate)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // An application belongs to a job
    public function job()
    {
        return $this->belongsTo(Job::class, 'job_id');
    }

    // An application has one test attempt
    public function testAttempt()
    {
        return $this->hasOne(TestAttempt::class, 'application_id');
    }

    // Accessor to get the test status
    public function getTestStatusAttribute()
    {
        if (!$this->testAttempt) {
            return 'pending';
        }
        
        return $this->testAttempt->status; // 'in_progress', 'completed', 'expired'
    }
}