<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueCallLog extends Model
{
    protected $table = 'antrean_call_logs';

    protected $fillable = [
        'antrean_visit_id',
        'aktor_ref',
        'jenis_panggilan',
        'nomor_penghitung',
        'status_audio',
        'waktu_panggil',
    ];

    protected function casts(): array
    {
        return [
            'nomor_penghitung' => 'integer',
            'waktu_panggil' => 'datetime',
        ];
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(QueueVisit::class, 'antrean_visit_id');
    }
}
