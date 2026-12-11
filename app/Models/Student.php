<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'department_id', 'roll_number', 'name', 'email',
        'father_name', 'semester', 'phone', 'address', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function resultsBySemester()
    {
        return $this->results()->with('subject')->get()
            ->groupBy(fn ($result) => $result->subject->semester)
            ->sortKeys();
    }

    // Admin sees every student; a teacher only sees students of the department and semester they teach
    public function scopeVisibleTo($query, User $user)
    {
        if ($user->role === 'admin') {
            return $query;
        }

        if ($user->role !== 'teacher') {
            return $query->whereRaw('1 = 0');
        }

        $pairs = Subject::where('teacher_id', $user->id)
            ->get(['department_id', 'semester'])
            ->unique(fn ($s) => $s->department_id . '-' . $s->semester);

        if ($pairs->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function ($q) use ($pairs) {
            foreach ($pairs as $pair) {
                $q->orWhere(fn ($inner) => $inner
                    ->where('department_id', $pair->department_id)
                    ->where('semester', $pair->semester));
            }
        });
    }
}