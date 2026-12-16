<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'pengguna';

    protected $attributes = [
        'role' => 'customer',
    ];

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'no_hp',
        'tanggal_lahir'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Password di-hash oleh cast `hashed` di bawah — satu-satunya mekanisme
    // hashing. Jangan pernah pre-hash password sebelum assignment dan jangan
    // tambahkan lagi mutator bcrypt (akan double-hash).
    protected $casts = [
        'email_verified_at' => 'datetime',
        'tanggal_lahir' => 'date',
        'password' => 'hashed',
    ];

    // Relasi dengan pesanan
    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna');
    }

    // Scope untuk filter berdasarkan role
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Accessor untuk nama lengkap
    public function getFullNameAttribute()
    {
        return $this->nama;
    }
}