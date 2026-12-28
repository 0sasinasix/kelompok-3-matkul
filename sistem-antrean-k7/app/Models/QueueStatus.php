<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QueueStatus extends Model
{
    protected $table = 'antrean_statuses';

    protected $primaryKey = 'kode_status';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'kode_status',
        'nama_status',
        'tahap_layanan',
        'tampil_display',
        'keterangan_operasional',
    ];

    protected function casts(): array
    {
        return [
            'kode_status' => 'integer',
            'tampil_display' => 'boolean',
        ];
    }

    public function visits(): HasMany
    {
        return $this->hasMany(QueueVisit::class, 'kode_status', 'kode_status');
    }
}
