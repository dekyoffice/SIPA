<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'username', 'nama_lengkap', 'email', 'password',
        'role', 'nip', 'jabatan', 'bidang', 'is_aktif',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'is_aktif'          => 'boolean',
        'email_verified_at' => 'datetime',
    ];

    // Alias untuk kompatibilitas properti
    public function getIsActiveAttribute(): bool { return (bool) ($this->attributes['is_aktif'] ?? true); }
    public function getNameAttribute(): string   { return $this->attributes['nama_lengkap'] ?? ''; }

    public function isSuperadmin(): bool { return $this->role === 'SUPERADMIN'; }
    public function isOperator(): bool   { return $this->role === 'OPERATOR'; }
    public function isViewer(): bool     { return $this->role === 'VIEWER'; }

    // Bisa mengedit data jika Superadmin atau Operator
    public function canEdit(): bool { return in_array($this->role, ['SUPERADMIN', 'OPERATOR']); }

    // Relasi
    public function tahunDifinalisasi()  { return $this->hasMany(Year::class, 'finalisasi_oleh'); }
    public function dokumenDpaUnggahan() { return $this->hasMany(DpaDocument::class, 'diunggah_oleh'); }
    public function jejakAudit()         { return $this->hasMany(AuditTrail::class, 'pengguna_id'); }
}
