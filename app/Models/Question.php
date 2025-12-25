<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'test_type_id',
        'question',
        'score'
    ];

    public function testType()
    {
        return $this->belongsTo(TestType::class);
    }

    public function variants()
    {
        return $this->hasMany(Variant::class);
    }

    public function trueFalse()
    {
        return $this->hasOne(TrueFalseQuestion::class);
    }

    public function shortAnswer()
    {
        return $this->hasOne(ShortAnswerQuestion::class);
    }
}

