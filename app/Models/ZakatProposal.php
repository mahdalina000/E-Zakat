<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZakatProposal extends Model
{
    protected $fillable = [
        'reporter_user_id',
        'warga_name', 'nik', 'phone', 'address', 'kelurahan', 'kecamatan',
        'latitude', 'longitude', 'description',
        'status', 'verified_by', 'verified_at', 'rejected_at', 'admin_note',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'verified_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_user_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }
}
