<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QueueSession extends Model
{
    protected $table = 'antrean_sessions';

    protected $fillable = [
        'jadwal_ref',
        'dokter_ref',
        'dokter_nama_snapshot',
        'poli_kode_ref',
        'poli_nama_snapshot',
        'tanggal_praktik',
        'jam_mulai',
        'jam_selesai',
        'status_sesi',
        'dibuka_pada',
        'waktu_tutup_terjadwal',
        'ditutup_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_praktik' => 'date',
            'dibuka_pada' => 'datetime',
            'waktu_tutup_terjadwal' => 'datetime',
            'ditutup_pada' => 'datetime',
        ];
    }

    public function visits(): HasMany
    {
        return $this->hasMany(QueueVisit::class, 'antrean_session_id');
    }
}
