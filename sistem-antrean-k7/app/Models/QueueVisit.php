<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QueueVisit extends Model
{
    protected $table = 'antrean_visits';

    protected $fillable = [
        'kunjungan_ref',
        'pasien_ref',
        'nama_pasien_snapshot',
        'dokter_ref',
        'dokter_nama_snapshot',
        'poli_kode_ref',
        'poli_nama_snapshot',
        'antrean_session_id',
        'nomor_antrean',
        'tanggal_antrean',
        'nomor_urut',
        'jenis_jaminan',
        'ttv_tersimpan_pada',
        'rekam_medis_ref',
        'pemeriksaan_tersimpan_pada',
        'ada_resep',
        'resep_ref',
        'pembayaran_lunas_pada',
        'obat_siap_pada',
        'kode_status',
        'jumlah_panggilan',
        'dimasukkan_kembali',
        'dimasukkan_kembali_pada',
        'urutan_prioritas',
        'jumlah_cetak',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_antrean' => 'date',
            'ttv_tersimpan_pada' => 'datetime',
            'pemeriksaan_tersimpan_pada' => 'datetime',
            'pembayaran_lunas_pada' => 'datetime',
            'obat_siap_pada' => 'datetime',
            'dimasukkan_kembali_pada' => 'datetime',
            'ada_resep' => 'boolean',
            'dimasukkan_kembali' => 'boolean',
            'jumlah_panggilan' => 'integer',
            'jumlah_cetak' => 'integer',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(QueueSession::class, 'antrean_session_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(QueueStatus::class, 'kode_status', 'kode_status');
    }

    public function ticket(): HasOne
    {
        return $this->hasOne(QueueTicket::class, 'antrean_visit_id');
    }

    public function callLogs(): HasMany
    {
        return $this->hasMany(QueueCallLog::class, 'antrean_visit_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(QueueStatusHistory::class, 'antrean_visit_id');
    }

    public function audioAnnouncements(): HasMany
    {
        return $this->hasMany(QueueAudio::class, 'antrean_visit_id');
    }
}
