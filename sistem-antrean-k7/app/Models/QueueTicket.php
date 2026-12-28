<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueTicket extends Model
{
    protected $table = 'antrean_tickets';

    protected $fillable = [
        'antrean_visit_id',
        'nomor_antrean',
        'nama_klinik',
        'poli_nama_snapshot',
        'dokter_nama_snapshot',
        'kunjungan_ref',
        'waktu_terbit',
        'jumlah_cetak',
    ];

    protected function casts(): array
    {
        return [
            'waktu_terbit' => 'datetime',
            'jumlah_cetak' => 'integer',
        ];
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(QueueVisit::class, 'antrean_visit_id');
    }
}
