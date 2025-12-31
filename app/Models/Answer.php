<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'selected_option',
        'is_correct',
        'test_attempt_id',
        'question_id'
    ];

    // An answer belongs to a test attempt
    public function testAttempt()
    {
        return $this->belongsTo(TestAttempt::class, 'test_attempt_id');
    }

    // An answer belongs to a question
    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}