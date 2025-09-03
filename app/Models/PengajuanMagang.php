<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PengajuanMagang extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengajuan_magang';

    protected $fillable = [
        'user_id',
        'nomor_pengajuan',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat_lengkap',
        'nomor_telepon',
        'email_aktif',
        'nomor_identitas',
        'file_cv',
        'file_surat_pengantar',
        'status',
        'catatan_admin',
        'tanggal_disetujui',
        'tanggal_ditolak',
        'diproses_oleh'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_disetujui' => 'datetime',
        'tanggal_ditolak' => 'datetime',
    ];

    protected $dates = [
        'tanggal_lahir',
        'tanggal_disetujui',
        'tanggal_ditolak',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu Review',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak'
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'disetujui' => 'success',
            'ditolak' => 'danger'
        ];

        return $colors[$this->status] ?? 'secondary';
    }



    public function getUmurAttribute()
    {
        if ($this->tanggal_lahir) {
            return $this->tanggal_lahir->age;
        }
        return null;
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Methods
    public function canBeEdited()
    {
        return in_array($this->status, ['pending']);
    }

    public function canBeCancelled()
    {
        return in_array($this->status, ['pending']);
    }

    public function hasCV()
    {
        return !empty($this->file_cv);
    }

    public function hasSuratPengantar()
    {
        return !empty($this->file_surat_pengantar);
    }

    public function isCompleteDocuments()
    {
        return $this->hasCV() && $this->hasSuratPengantar();
    }

    public function approve($adminId, $catatan = null)
    {
        $this->update([
            'status' => 'disetujui',
            'catatan_admin' => $catatan,
            'tanggal_disetujui' => now(),
            'diproses_oleh' => $adminId
        ]);
    }

    public function reject($adminId, $catatan = null)
    {
        $this->update([
            'status' => 'ditolak',
            'catatan_admin' => $catatan,
            'tanggal_ditolak' => now(),
            'diproses_oleh' => $adminId
        ]);
    }
}