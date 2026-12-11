<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles()
    {
        return $this->hasMany(UserRole::class);
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    // $user->role gives the slug of the first active role (admin, teacher or student)
    protected function role(): Attribute
    {
        return Attribute::get(fn () => $this->roles->firstWhere('is_active', true)?->slug);
    }

    public function hasRole(string ...$slugs): bool
    {
        return $this->roles
            ->where('is_active', true)
            ->whereIn('slug', $slugs)
            ->isNotEmpty();
    }

    public function scopeWithRole($query, string $slug)
    {
        return $query->whereHas('roles', fn ($q) => $q->where('slug', $slug)->where('is_active', true));
    }

    // Creates a user together with its role row
    public static function createWithRole(array $attributes, string $slug): self
    {
        return DB::transaction(function () use ($attributes, $slug) {
            $user = static::create($attributes);

            $user->roles()->create([
                'name' => ucfirst($slug),
                'slug' => $slug,
                'is_active' => true,
            ]);

            return $user;
        });
    }
}