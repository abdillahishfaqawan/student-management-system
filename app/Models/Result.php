<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = ['student_id', 'subject_id', 'marks'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // [grade, grade points]
    public function grade(): array
    {
        return match (true) {
            $this->marks >= 85 => ['A', 4.0],
            $this->marks >= 75 => ['B', 3.0],
            $this->marks >= 65 => ['C', 2.0],
            $this->marks >= 50 => ['D', 1.0],
            default => ['F', 0.0],
        };
    }
}