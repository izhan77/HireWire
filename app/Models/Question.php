<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_id',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'marks',
    ];

    // ✅ Accessors to handle uppercase column names in database
    public function getOptionAAttribute($value)
    {
        return $value ?? $this->attributes['option_A'] ?? null;
    }

    public function setOptionAAttribute($value)
    {
        $this->attributes['option_A'] = $value;
    }

    public function getOptionBAttribute($value)
    {
        return $value ?? $this->attributes['option_B'] ?? null;
    }

    public function setOptionBAttribute($value)
    {
        $this->attributes['option_B'] = $value;
    }

    public function getOptionCAttribute($value)
    {
        return $value ?? $this->attributes['option_C'] ?? null;
    }

    public function setOptionCAttribute($value)
    {
        $this->attributes['option_C'] = $value;
    }

    public function getOptionDAttribute($value)
    {
        return $value ?? $this->attributes['option_D'] ?? null;
    }

    public function setOptionDAttribute($value)
    {
        $this->attributes['option_D'] = $value;
    }

    public function test()
    {
        return $this->belongsTo(Test::class, 'test_id', 'id');
    }

    // ✅ Question has many answers (from test attempts)
    public function answers()
    {
        return $this->hasMany(Answer::class, 'question_id', 'id');
    }
}
