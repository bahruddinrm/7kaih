<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'username',
        'password',
        'role',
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

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // User memiliki satu profil siswa
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'user_id', 'id');
    }

    // User memiliki satu profil guru
    public function guru()
    {
        return $this->hasOne(Guru::class, 'user_id', 'id');
    }

    // User memiliki satu profil orang tua
    public function orangTua()
    {
        return $this->hasOne(OrangTua::class);
    }

    public function jurnalDiverifikasi()
    {
        return $this->hasMany(
            VerifikasiJurnal::class,
            'diverifikasi_oleh'
        );
    }
}
