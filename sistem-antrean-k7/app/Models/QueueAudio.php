<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueAudio extends Model
{
    protected $table = 'antrean_audio_queue';

    protected $fillable = [
        'antrean_visit_id',
        'jenis',
        'nomor_antrean',
        'dokter_nama_snapshot',
        'poli_nama_snapshot',
        'loket',
        'status',
        'waktu_tekan',
        'mulai_diputar',
        'selesai_diputar',
        'pesan_gagal',
    ];

    protected function casts(): array
    {
        return [
            'waktu_tekan' => 'datetime',
            'mulai_diputar' => 'datetime',
            'selesai_diputar' => 'datetime',
        ];
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(QueueVisit::class, 'antrean_visit_id');
    }
}
