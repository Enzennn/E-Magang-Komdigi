<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'place_of_birth',
        'date_of_birth',
        'identity_number',
        'nim_nip',
        'program_studi',
        'profile_photo',
        'email_verified_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'date_of_birth' => 'date',
    ];

    public function pengajuanMagang(): HasMany
    {
        return $this->hasMany(PengajuanMagang::class);
    }

    public function pengajuanDiproses(): HasMany
    {
        return $this->hasMany(PengajuanMagang::class, 'diproses_oleh');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPelamar(): bool
    {
        return $this->role === 'pelamar';
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopePelamar($query)
    {
        return $query->where('role', 'pelamar');
    }

    /**
     * Get role label
     */
    public function getRoleLabelAttribute()
    {
        return match ($this->role) {
            'admin' => 'Administrator',
            'pelamar' => 'Pelamar',
            default => 'Unknown'
        };
    }

    /**
     * Get full profile photo URL
     */
    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo && file_exists(public_path('storage/' . $this->profile_photo))) {
            return asset('storage/' . $this->profile_photo);
        }

        // Default avatar based on name initials
        $initials = collect(explode(' ', $this->name))
            ->map(fn($name) => strtoupper(substr($name, 0, 1)))
            ->take(2)
            ->implode('');

        return 'https://ui-avatars.com/api/?name=' . urlencode($initials) . '&color=ffffff&background=006db0&size=200';
    }

    /**
     * Get age from date of birth
     */
    public function getAgeAttribute()
    {
        if ($this->date_of_birth) {
            return $this->date_of_birth->age;
        }
        return null;
    }

    /**
     * Get total pengajuan count
     */
    public function getTotalPengajuanAttribute()
    {
        return $this->pengajuanMagang()->count();
    }

    /**
     * Get remaining quota for pengajuan
     */
    public function getSisaKuotaPengajuanAttribute()
    {
        return max(0, 5 - $this->total_pengajuan);
    }

    /**
     * Check if user can create new pengajuan
     */
    public function canCreatePengajuan()
    {
        // Cek kuota masih ada
        if ($this->sisa_kuota_pengajuan <= 0) {
            return false;
        }

        // Cek status pengajuan terakhir
        $latestPengajuan = $this->pengajuanMagang()->orderBy('created_at', 'desc')->first();

        if (!$latestPengajuan) {
            // Belum pernah mengajukan, boleh mengajukan
            return true;
        }

        // Hanya boleh mengajukan jika pengajuan terakhir ditolak
        return $latestPengajuan->status === 'ditolak';
    }

    /**
     * Check if user has active (pending) pengajuan
     */
    public function hasActivePengajuan()
    {
        return $this->pengajuanMagang()->where('status', 'pending')->exists();
    }

    /**
     * Get latest pengajuan status
     */
    public function getLatestPengajuanStatusAttribute()
    {
        $latest = $this->pengajuanMagang()->orderBy('created_at', 'desc')->first();
        return $latest ? $latest->status : null;
    }

    /**
     * Get reason why user cannot create pengajuan
     */
    public function getCannotCreatePengajuanReasonAttribute()
    {
        if ($this->sisa_kuota_pengajuan <= 0) {
            return 'Kuota pengajuan sudah habis (5/5)';
        }

        $latestPengajuan = $this->pengajuanMagang()->orderBy('created_at', 'desc')->first();

        if (!$latestPengajuan) {
            return null; // Bisa mengajukan
        }

        switch ($latestPengajuan->status) {
            case 'pending':
                return 'Masih ada pengajuan yang sedang diproses';
            case 'disetujui':
                return 'Pengajuan sudah disetujui, tidak dapat mengajukan lagi';
            case 'ditolak':
                return null; // Bisa mengajukan
            default:
                return 'Status pengajuan tidak dikenali';
        }
    }
}
