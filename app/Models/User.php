<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_UMUM = 'ROLE_UMUM';
    public const ROLE_ADMIN = 'ROLE_ADMIN';

    protected $fillable = [
        'username',
        'email',
        'password',
        'name',
        'whatsapp',
        'birth_date',
        'address',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN && (bool) $this->is_active;
    }

    public function getAgeAttribute(): ?int
    {
        if (! $this->birth_date) {
            return null;
        }

        return Carbon::parse($this->birth_date)->age;
    }

    public function getAgeCategoryAttribute(): string
    {
        $age = $this->age;

        if ($age === null) {
            return 'Belum Diisi';
        }

        return match (true) {
            $age >= 0 && $age <= 9 => 'Anak',
            $age >= 10 && $age <= 14 => 'Remaja Awal',
            $age >= 15 && $age <= 19 => 'Remaja Tengah',
            $age >= 20 && $age <= 24 => 'Remaja Akhir',
            default => 'Dewasa',
        };
    }
}