<?php

namespace App\Services;

use App\Models\QueueAudio;
use App\Models\QueueCallLog;
use App\Models\QueueSession;
use App\Models\QueueSetting;
use App\Models\QueueStatusHistory;
use App\Models\QueueTicket;
use App\Models\QueueVisit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QueuePoliService
{
    public function registrationDashboard(): array
    {
        $sessions = QueueSession::query()
            ->whereDate('tanggal_praktik', today())
            ->whereIn('status_sesi', ['TERBUKA', 'TERTUNDA'])
            ->orderBy('poli_nama_snapshot')
            ->orderBy('jam_mulai')
            ->get();

        $todaySession = fn (Builder $query) => $query->whereHas(
            'session',
            fn (Builder $sessionQuery) => $sessionQuery
                ->whereDate('tanggal_praktik', today())
                ->whereIn('status_sesi', ['TERBUKA', 'TERTUNDA']),
        );

        $activeVisits = QueueVisit::query()
            ->with(['session', 'ticket', 'status'])
            ->whereIn('kode_status', [1, 7])
            ->where($todaySession)
            ->orderBy('poli_nama_snapshot')
            ->orderByRaw('COALESCE(urutan_prioritas, 4294967295)')
            ->orderBy('ttv_tersimpan_pada')
            ->get();

        $missedVisits = QueueVisit::query()
            ->with(['session', 'ticket'])
            ->where('kode_status', 8)
            ->where($todaySession)
            ->orderBy('poli_nama_snapshot')
            ->orderBy('updated_at')
            ->get();

        $visitsAwaitingTtv = QueueVisit::query()
            ->with('session')
            ->whereNull('kode_status')
            ->whereNull('nomor_antrean')
            ->where($todaySession)
            ->orderBy('created_at')
            ->get();

        return compact('sessions', 'activeVisits', 'missedVisits', 'visitsAwaitingTtv');
    }

    public function doctorDashboard(string $doctorRef): array
    {
        $session = QueueSession::query()
            ->where('dokter_ref', $doctorRef)
            ->whereDate('tanggal_praktik', today())
            ->whereIn('status_sesi', ['TERBUKA', 'TERTUNDA'])
            ->orderByRaw("CASE WHEN status_sesi = 'TERBUKA' THEN 0 ELSE 1 END")
            ->orderBy('jam_mulai')
            ->first();

        if (! $session) {
            return [
                'session' => null,
                'waitingVisits' => collect(),
                'currentVisit' => null,
                'missedVisits' => collect(),
            ];
        }

        $waitingVisits = $this->waitingVisitsQuery($session->id)->get();
        $currentVisit = QueueVisit::query()
            ->with(['ticket', 'status'])
            ->where('antrean_session_id', $session->id)
            ->where('kode_status', 7)
            ->first();
        $missedVisits = QueueVisit::query()
            ->with(['ticket', 'status'])
            ->where('antrean_session_id', $session->id)
            ->where('kode_status', 8)
            ->orderBy('updated_at')
            ->get();

        return compact('session', 'waitingVisits', 'currentVisit', 'missedVisits');
    }

    public function createUnnumberedVisit(array $data, string $actorRef): QueueVisit
    {
        return DB::transaction(function () use ($data, $actorRef): QueueVisit {
            $this->lockNumberSettings();
            $session = QueueSession::query()
                ->whereKey($data['antrean_session_id'])
                ->lockForUpdate()
                ->first();

            if (! $session || ! $session->tanggal_praktik->isToday() || ! in_array($session->status_sesi, ['TERBUKA', 'TERTUNDA'], true)) {
                $this->fail('antrean_session_id', 'Sesi poli tidak tersedia untuk kunjungan hari ini.');
            }

            if (QueueVisit::query()->where('kunjungan_ref', $data['kunjungan_ref'])->exists()) {
                $this->fail('kunjungan_ref', 'ID kunjungan tersebut sudah tercatat.');
            }

            $visit = QueueVisit::query()->create([
                'kunjungan_ref' => $data['kunjungan_ref'],
                'pasien_ref' => $data['pasien_ref'] ?? null,
                'nama_pasien_snapshot' => $data['nama_pasien'],
                'dokter_ref' => $session->dokter_ref,
                'dokter_nama_snapshot' => $session->dokter_nama_snapshot,
                'poli_kode_ref' => $session->poli_kode_ref,
                'poli_nama_snapshot' => $session->poli_nama_snapshot,
                'antrean_session_id' => $session->id,
                'jenis_jaminan' => $data['jenis_jaminan'],
            ]);

            $this->recordHistory(
                visit: $visit,
                from: null,
                to: null,
                action: 'KUNJUNGAN_DICATAT',
                trigger: 'DATA_KUNJUNGAN_DITERIMA',
                actorRef: $actorRef,
                actorRole: 'REGISTRASI',
            );

            return $visit;
        });
    }

    public function issueNumberAfterTtv(string $visitRef, string $actorRef): QueueVisit
    {
        $problem = null;
        $visit = DB::transaction(function () use ($visitRef, $actorRef, &$problem): ?QueueVisit {
            $settings = $this->lockNumberSettings();
            $visit = QueueVisit::query()
                ->where('kunjungan_ref', $visitRef)
                ->lockForUpdate()
                ->first();

            if (! $visit) {
                $this->recordRejectedSignal(null, $visitRef, 'TTV_TIDAK_DIKENAL', $actorRef);
                $problem = 'ID kunjungan tidak ditemukan; sinyal TTV ditolak.';

                return null;
            }

            if ($visit->nomor_antrean !== null || $visit->kode_status !== null || $visit->ttv_tersimpan_pada !== null) {
                $this->recordRejectedSignal($visit, $visitRef, 'TTV_DUPLIKAT', $actorRef);
                $problem = 'Sinyal TTV ditolak karena kunjungan sudah memiliki nomor atau pernah diproses.';

                return null;
            }

            $session = $visit->antrean_session_id
                ? QueueSession::query()->whereKey($visit->antrean_session_id)->lockForUpdate()->first()
                : null;

            if ($visit->antrean_session_id && (! $session || ! $session->tanggal_praktik->isToday() || $session->status_sesi === 'DITUTUP')) {
                $this->recordRejectedSignal($visit, $visitRef, 'SESI_TIDAK_TERSEDIA', $actorRef);
                $problem = 'Sinyal TTV ditolak karena sesi poli sudah ditutup atau tidak berlaku hari ini.';

                return null;
            }

            $lastNumber = (int) QueueVisit::query()
                ->where('poli_kode_ref', $visit->poli_kode_ref)
                ->whereDate('tanggal_antrean', today())
                ->max('nomor_urut');

            if ($lastNumber >= $settings->kapasitas_nomor_per_poli) {
                $this->recordRejectedSignal($visit, $visitRef, 'KAPASITAS_NOMOR_PENUH', $actorRef);
                $problem = 'Nomor antrean poli hari ini sudah mencapai kapasitas.';

                return null;
            }

            $ordinal = $lastNumber + 1;
            $number = sprintf('%s-%03d', $visit->poli_kode_ref, $ordinal);
            $now = now();

            $visit->fill([
                'nomor_antrean' => $number,
                'tanggal_antrean' => today(),
                'nomor_urut' => $ordinal,
                'ttv_tersimpan_pada' => $now,
                'kode_status' => 1,
                'jumlah_panggilan' => 0,
                'urutan_prioritas' => $session ? $this->appendWaitingPriority($session->id) : null,
            ])->save();

            QueueTicket::query()->create([
                'antrean_visit_id' => $visit->id,
                'nomor_antrean' => $number,
                'nama_klinik' => 'Klinik UNISA',
                'poli_nama_snapshot' => $visit->poli_nama_snapshot,
                'dokter_nama_snapshot' => $visit->dokter_nama_snapshot,
                'kunjungan_ref' => $visit->kunjungan_ref,
                'waktu_terbit' => $now,
            ]);

            $this->recordHistory(
                visit: $visit,
                from: null,
                to: 1,
                action: 'STATUS',
                trigger: 'TTV_TERSIMPAN',
                actorRef: $actorRef,
                actorRole: 'REGISTRASI',
                metadata: ['nomor_urut' => $ordinal],
            );

            return $visit->fresh('ticket');
        });

        if ($problem !== null) {
            $this->fail('kunjungan_ref', $problem);
        }

        if (! $visit) {
            $this->fail('kunjungan_ref', 'Nomor antrean tidak berhasil diterbitkan.');
        }

        return $visit;
    }

    public function callNextOrRepeat(string $doctorRef): QueueVisit
    {
        return DB::transaction(function () use ($doctorRef): QueueVisit {
            $session = $this->lockOpenSession($doctorRef);
            $activeVisit = QueueVisit::query()
                ->where('poli_kode_ref', $session->poli_kode_ref)
                ->whereDate('tanggal_antrean', today())
                ->where('kode_status', 7)
                ->lockForUpdate()
                ->first();

            if ($activeVisit && $activeVisit->antrean_session_id !== $session->id) {
                $this->fail('antrean', 'Pasien di poli ini sedang dipanggil pada sesi lain.');
            }

            $isRepeat = $activeVisit !== null;
            $visit = $activeVisit ?? $this->waitingVisitsQuery($session->id, lock: true)->first();

            if (! $visit) {
                $this->fail('antrean', 'Tidak ada pasien yang menunggu untuk dipanggil.');
            }

            if ($visit->jumlah_panggilan >= 3) {
                $this->fail('antrean', 'Batas tiga panggilan sudah tercapai; gunakan tombol Lewati.');
            }

            $callNumber = $visit->jumlah_panggilan + 1;
            $now = now();
            $visit->fill([
                'kode_status' => 7,
                'jumlah_panggilan' => $callNumber,
            ])->save();

            QueueCallLog::query()->create([
                'antrean_visit_id' => $visit->id,
                'aktor_ref' => $doctorRef,
                'jenis_panggilan' => $isRepeat ? 'PANGGIL_ULANG' : 'PANGGIL',
                'nomor_penghitung' => $callNumber,
                'status_audio' => 'MENUNGGU',
                'waktu_panggil' => $now,
            ]);

            QueueAudio::query()->create([
                'antrean_visit_id' => $visit->id,
                'jenis' => $isRepeat ? 'PANGGIL_ULANG' : 'PANGGIL',
                'nomor_antrean' => $visit->nomor_antrean,
                'dokter_nama_snapshot' => $visit->dokter_nama_snapshot,
                'poli_nama_snapshot' => $visit->poli_nama_snapshot,
                'status' => 'MENUNGGU',
                'waktu_tekan' => $now,
            ]);

            if (! $isRepeat) {
                $this->recordHistory(
                    visit: $visit,
                    from: 1,
                    to: 7,
                    action: 'STATUS',
                    trigger: 'PANGGIL_DOKTER',
                    actorRef: $doctorRef,
                    actorRole: 'DOKTER',
                    metadata: ['nomor_penghitung' => $callNumber],
                );
            }

            return $visit->fresh(['ticket', 'status']);
        });
    }

    public function skipCurrent(string $doctorRef): QueueVisit
    {
        return DB::transaction(function () use ($doctorRef): QueueVisit {
            $session = $this->lockOpenSession($doctorRef);
            $visit = QueueVisit::query()
                ->where('antrean_session_id', $session->id)
                ->where('kode_status', 7)
                ->lockForUpdate()
                ->first();

            if (! $visit) {
                $this->fail('antrean', 'Tidak ada pasien yang sedang dipanggil.');
            }

            if ($visit->jumlah_panggilan !== 3) {
                $this->fail('antrean', 'Pasien hanya dapat dilewati setelah tiga kali panggilan.');
            }

            $visit->update(['kode_status' => 8]);
            $this->recordHistory(
                visit: $visit,
                from: 7,
                to: 8,
                action: 'STATUS',
                trigger: 'DILEWATI_SETELAH_TIGA_PANGGILAN',
                actorRef: $doctorRef,
                actorRole: 'DOKTER',
            );

            return $visit->fresh(['ticket', 'status']);
        });
    }

    public function receiveExaminationSignal(string $doctorRef, array $signal): QueueVisit
    {
        return DB::transaction(function () use ($doctorRef, $signal): QueueVisit {
            $session = $this->lockOpenSession($doctorRef);
            $visit = QueueVisit::query()
                ->where('antrean_session_id', $session->id)
                ->where('kode_status', 7)
                ->lockForUpdate()
                ->first();

            if (! $visit) {
                $this->fail('antrean', 'Tidak ada pasien yang sedang dipanggil untuk menerima sinyal rekam pemeriksaan.');
            }

            if ($visit->pemeriksaan_tersimpan_pada !== null) {
                $this->fail('antrean', 'Sinyal rekam pemeriksaan untuk kunjungan ini sudah diterima.');
            }

            $now = now();
            $visit->fill([
                'rekam_medis_ref' => $signal['rekam_medis_ref'],
                'pemeriksaan_tersimpan_pada' => $now,
                'ada_resep' => $signal['ada_resep'],
                'resep_ref' => $signal['ada_resep'] ? $signal['resep_ref'] : null,
            ])->save();

            $this->recordHistory(
                visit: $visit,
                from: 7,
                to: 7,
                action: 'SINYAL_REKAM_MEDIS',
                trigger: 'REKAM_PEMERIKSAAN_TERSIMPAN',
                actorRef: $doctorRef,
                actorRole: 'DOKTER',
                metadata: ['ada_resep' => (bool) $signal['ada_resep']],
            );

            return $visit->fresh(['ticket', 'status']);
        });
    }

    public function completeCurrent(string $doctorRef): QueueVisit
    {
        return DB::transaction(function () use ($doctorRef): QueueVisit {
            $session = $this->lockOpenSession($doctorRef);
            $visit = QueueVisit::query()
                ->where('antrean_session_id', $session->id)
                ->where('kode_status', 7)
                ->lockForUpdate()
                ->first();

            if (! $visit) {
                $this->fail('antrean', 'Tidak ada pasien yang sedang dipanggil.');
            }

            if ($visit->pemeriksaan_tersimpan_pada === null) {
                $this->fail('antrean', 'Selesai / Simpan tersedia setelah sinyal rekam pemeriksaan tersimpan diterima.');
            }

            $visit->update(['kode_status' => 2]);
            $this->recordHistory(
                visit: $visit,
                from: 7,
                to: 2,
                action: 'STATUS',
                trigger: 'PEMERIKSAAN_SELESAI',
                actorRef: $doctorRef,
                actorRole: 'DOKTER',
            );

            return $visit->fresh(['ticket', 'status']);
        });
    }

    public function reinsertMissed(
        QueueVisit $visit,
        string $submittedVisitRef,
        string $submittedTicketNumber,
        string $actorRef,
    ): QueueVisit {
        if (! $visit->antrean_session_id) {
            $this->fail('antrean', 'Sesi poli untuk kunjungan ini tidak tersedia.');
        }

        return DB::transaction(function () use ($visit, $submittedVisitRef, $submittedTicketNumber, $actorRef): QueueVisit {
            $session = QueueSession::query()
                ->whereKey($visit->antrean_session_id)
                ->lockForUpdate()
                ->first();
            $lockedVisit = QueueVisit::query()
                ->whereKey($visit->id)
                ->lockForUpdate()
                ->first();

            if (! $session || $session->status_sesi !== 'TERBUKA') {
                $this->fail('antrean', 'Pasien hanya dapat dimasukkan lagi saat sesi poli masih terbuka.');
            }

            if (! $lockedVisit || $lockedVisit->kode_status !== 8 || $lockedVisit->dimasukkan_kembali) {
                $this->fail('antrean', 'Kunjungan ini bukan pasien terlewat yang dapat dimasukkan lagi.');
            }

            $ticket = QueueTicket::query()
                ->where('antrean_visit_id', $lockedVisit->id)
                ->first();

            if (
                ! $ticket
                || ! hash_equals($lockedVisit->kunjungan_ref, $submittedVisitRef)
                || ! hash_equals($ticket->nomor_antrean, $submittedTicketNumber)
            ) {
                $this->fail('antrean', 'ID kunjungan dan nomor pada struk tidak cocok.');
            }

            $waiting = $this->waitingVisitsQuery($session->id, lock: true)->get()->all();
            array_splice($waiting, min(3, count($waiting)), 0, [$lockedVisit]);
            $now = now();

            foreach ($waiting as $index => $waitingVisit) {
                $waitingVisit->urutan_prioritas = $index + 1;
                $waitingVisit->save();
            }

            $lockedVisit->fill([
                'kode_status' => 1,
                'jumlah_panggilan' => 0,
                'dimasukkan_kembali' => true,
                'dimasukkan_kembali_pada' => $now,
            ])->save();

            $this->recordHistory(
                visit: $lockedVisit,
                from: 8,
                to: 1,
                action: 'STATUS',
                trigger: 'MASUKAN_LAGI',
                actorRef: $actorRef,
                actorRole: 'REGISTRASI',
                metadata: ['urutan_prioritas' => $lockedVisit->urutan_prioritas],
            );

            return $lockedVisit->fresh(['ticket', 'status']);
        });
    }

    public function recordTicketPrint(QueueTicket $ticket, string $actorRef): QueueTicket
    {
        return DB::transaction(function () use ($ticket, $actorRef): QueueTicket {
            $lockedTicket = QueueTicket::query()
                ->whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();
            $visit = QueueVisit::query()
                ->whereKey($lockedTicket->antrean_visit_id)
                ->lockForUpdate()
                ->firstOrFail();
            $printCount = $lockedTicket->jumlah_cetak + 1;

            $lockedTicket->update(['jumlah_cetak' => $printCount]);
            $visit->update(['jumlah_cetak' => $printCount]);

            $this->recordHistory(
                visit: $visit,
                from: $visit->kode_status,
                to: $visit->kode_status,
                action: $printCount === 1 ? 'CETAK_STRUK' : 'CETAK_ULANG_STRUK',
                trigger: 'PETUGAS_REGISTRASI',
                actorRef: $actorRef,
                actorRole: 'REGISTRASI',
                metadata: ['jumlah_cetak' => $printCount],
            );

            return $lockedTicket->fresh('visit');
        });
    }

    private function lockOpenSession(string $doctorRef): QueueSession
    {
        $session = QueueSession::query()
            ->where('dokter_ref', $doctorRef)
            ->whereDate('tanggal_praktik', today())
            ->where('status_sesi', 'TERBUKA')
            ->lockForUpdate()
            ->first();

        if (! $session) {
            $this->fail('antrean', 'Tidak ada sesi poli terbuka untuk akun dokter ini hari ini.');
        }

        return $session;
    }

    private function lockNumberSettings(): QueueSetting
    {
        $settings = QueueSetting::query()->whereKey(1)->lockForUpdate()->first();

        if (! $settings || $settings->kapasitas_nomor_per_poli < 1) {
            $this->fail('antrean', 'Pengaturan kapasitas nomor antrean belum tersedia.');
        }

        return $settings;
    }

    private function appendWaitingPriority(int $sessionId): int
    {
        $waiting = $this->waitingVisitsQuery($sessionId, lock: true)->get();

        foreach ($waiting as $index => $waitingVisit) {
            $priority = $index + 1;

            if ($waitingVisit->urutan_prioritas !== $priority) {
                $waitingVisit->update(['urutan_prioritas' => $priority]);
            }
        }

        return $waiting->count() + 1;
    }

    private function waitingVisitsQuery(int $sessionId, bool $lock = false): Builder
    {
        $query = QueueVisit::query()
            ->with(['ticket', 'status'])
            ->where('antrean_session_id', $sessionId)
            ->where('kode_status', 1)
            ->orderByRaw('COALESCE(urutan_prioritas, 4294967295)')
            ->orderBy('ttv_tersimpan_pada')
            ->orderBy('id');

        return $lock ? $query->lockForUpdate() : $query;
    }

    private function recordRejectedSignal(
        ?QueueVisit $visit,
        string $visitRef,
        string $trigger,
        string $actorRef,
    ): void {
        $this->recordHistory(
            visit: $visit,
            from: $visit?->kode_status,
            to: $visit?->kode_status,
            action: 'PENOLAKAN_SINYAL',
            trigger: $trigger,
            actorRef: $actorRef,
            actorRole: 'REGISTRASI',
            visitRef: $visitRef,
        );
    }

    private function recordHistory(
        ?QueueVisit $visit,
        ?int $from,
        ?int $to,
        string $action,
        string $trigger,
        string $actorRef,
        string $actorRole,
        array $metadata = [],
        ?string $visitRef = null,
    ): void {
        QueueStatusHistory::query()->create([
            'antrean_visit_id' => $visit?->id,
            'kunjungan_ref' => $visit?->kunjungan_ref ?? $visitRef,
            'nomor_antrean' => $visit?->nomor_antrean,
            'status_asal' => $from,
            'status_tujuan' => $to,
            'jenis_aksi' => $action,
            'pemicu' => $trigger,
            'aktor_ref' => $actorRef,
            'aktor_peran' => $actorRole,
            'metadata' => $metadata ?: null,
            'waktu' => now(),
        ]);
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
