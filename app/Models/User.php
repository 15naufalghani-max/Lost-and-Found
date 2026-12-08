<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const CAMPUS_EMAIL_REGEX = '/^[a-zA-Z0-9._%+-]+@(mahasiswa|dosen)\.upnvj\.ac\.id$/i';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nim',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'notification_settings' => 'array',
        ];
    }

    /** Jenis notifikasi yang bisa dimatikan di halaman Pengaturan. */
    public const NOTIFICATION_TYPES = ['barang_ditemukan', 'laporan_diarsipkan', 'komentar_baru'];

    /**
     * Cek apakah user mau menerima notifikasi jenis tertentu.
     * Bawaannya semua aktif. Status klaim selalu aktif, jadi tidak ada di daftar.
     */
    public function wantsNotification(string $type): bool
    {
        return (bool) (($this->notification_settings ?? [])[$type] ?? true);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }
    public function claimedItems(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'claims')
            ->withPivot('id', 'answer', 'proof_image', 'status', 'reviewed_at')
            ->withTimestamps();
    }
}
