<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueStatusHistory extends Model
{
    protected $table = 'antrean_status_histories';

    public $timestamps = false;

    protected $fillable = [
        'antrean_visit_id',
        'kunjungan_ref',
        'nomor_antrean',
        'status_asal',
        'status_tujuan',
        'jenis_aksi',
        'pemicu',
        'aktor_ref',
        'aktor_peran',
        'metadata',
        'waktu',
    ];

    protected function casts(): array
    {
        return [
            'status_asal' => 'integer',
            'status_tujuan' => 'integer',
            'metadata' => 'array',
            'waktu' => 'datetime',
        ];
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(QueueVisit::class, 'antrean_visit_id');
    }
}
