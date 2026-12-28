<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueSetting extends Model
{
    protected $table = 'antrean_settings';

    protected $fillable = [
        'kapasitas_nomor_per_poli',
        'jeda_audio_detik',
        'tenggang_tutup_sesi_menit',
        'waktu_pengaman_tutup',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas_nomor_per_poli' => 'integer',
            'jeda_audio_detik' => 'integer',
            'tenggang_tutup_sesi_menit' => 'integer',
        ];
    }
}
