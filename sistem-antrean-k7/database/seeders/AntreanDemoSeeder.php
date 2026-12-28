<?php

namespace Database\Seeders;

use App\Models\QueueCallLog;
use App\Models\QueueSession;
use App\Models\QueueSetting;
use App\Models\QueueStatus;
use App\Models\QueueStatusHistory;
use App\Models\QueueTicket;
use App\Models\QueueVisit;
use Illuminate\Database\Seeder;

class AntreanDemoSeeder extends Seeder
{
    public function run(): void
    {
        QueueStatus::query()->upsert([
            ['kode_status' => 1, 'nama_status' => 'Menunggu Poli (TTV Terisi)', 'tahap_layanan' => 'Poliklinik', 'tampil_display' => true, 'keterangan_operasional' => 'TTV tersimpan dan nomor antrean terbit.'],
            ['kode_status' => 2, 'nama_status' => 'Menunggu Pembayaran', 'tahap_layanan' => 'Kasir', 'tampil_display' => false, 'keterangan_operasional' => 'Pemeriksaan selesai; menunggu sinyal pembayaran lunas.'],
            ['kode_status' => 3, 'nama_status' => 'Lunas, Menunggu Penyiapan Obat', 'tahap_layanan' => 'Farmasi', 'tampil_display' => true, 'keterangan_operasional' => 'Pasien berresep menunggu obat disiapkan.'],
            ['kode_status' => 4, 'nama_status' => 'Obat Siap Diambil', 'tahap_layanan' => 'Farmasi', 'tampil_display' => true, 'keterangan_operasional' => 'Obat siap dan menunggu panggilan loket.'],
            ['kode_status' => 5, 'nama_status' => 'Dipanggil ke Loket Obat', 'tahap_layanan' => 'Farmasi', 'tampil_display' => true, 'keterangan_operasional' => 'Pasien dipanggil satu kali ke loket farmasi.'],
            ['kode_status' => 6, 'nama_status' => 'Selesai', 'tahap_layanan' => 'Penutupan', 'tampil_display' => false, 'keterangan_operasional' => 'Kunjungan selesai dan tidak memiliki transisi keluar.'],
            ['kode_status' => 7, 'nama_status' => 'Sedang Dipanggil Dokter', 'tahap_layanan' => 'Poliklinik', 'tampil_display' => true, 'keterangan_operasional' => 'Pasien sedang dipanggil dokter; maksimal tiga panggilan.'],
            ['kode_status' => 8, 'nama_status' => 'Terlewat', 'tahap_layanan' => 'Poliklinik', 'tampil_display' => false, 'keterangan_operasional' => 'Pasien dapat dimasukkan lagi satu kali selama sesi terbuka.'],
            ['kode_status' => 9, 'nama_status' => 'Ditutup, Tidak Dilayani', 'tahap_layanan' => 'Poliklinik', 'tampil_display' => false, 'keterangan_operasional' => 'Kunjungan ditutup dan harus didaftarkan ulang.'],
        ], ['kode_status'], ['nama_status', 'tahap_layanan', 'tampil_display', 'keterangan_operasional']);

        QueueSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'kapasitas_nomor_per_poli' => 100,
                'jeda_audio_detik' => 3,
                'tenggang_tutup_sesi_menit' => 30,
                'waktu_pengaman_tutup' => '23:59:00',
            ],
        );

        $now = now();
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();
        $sessionUmum = QueueSession::query()->updateOrCreate(
            ['jadwal_ref' => 'JADWAL-DEMO-PU-01', 'tanggal_praktik' => $today],
            [
                'dokter_ref' => 'DOKTER-DEMO-01',
                'dokter_nama_snapshot' => 'Dr. Rina Demo',
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '14:00:00',
                'status_sesi' => 'TERBUKA',
                'dibuka_pada' => $now->copy()->startOfDay()->addHours(8),
                'waktu_tutup_terjadwal' => $now->copy()->startOfDay()->addHours(14)->addMinutes(30),
                'ditutup_pada' => null,
            ],
        );

        $sessionGigi = QueueSession::query()->updateOrCreate(
            ['jadwal_ref' => 'JADWAL-DEMO-PG-01', 'tanggal_praktik' => $today],
            [
                'dokter_ref' => 'DOKTER-DEMO-02',
                'dokter_nama_snapshot' => 'Dr. Budi Demo',
                'poli_kode_ref' => 'PG',
                'poli_nama_snapshot' => 'Poli Gigi',
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '15:00:00',
                'status_sesi' => 'TERBUKA',
                'dibuka_pada' => $now->copy()->startOfDay()->addHours(9),
                'waktu_tutup_terjadwal' => $now->copy()->startOfDay()->addHours(15)->addMinutes(30),
                'ditutup_pada' => null,
            ],
        );

        $sessionLama = QueueSession::query()->updateOrCreate(
            ['jadwal_ref' => 'JADWAL-DEMO-PU-LAMA', 'tanggal_praktik' => $yesterday],
            [
                'dokter_ref' => 'DOKTER-DEMO-01',
                'dokter_nama_snapshot' => 'Dr. Rina Demo',
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '14:00:00',
                'status_sesi' => 'DITUTUP',
                'dibuka_pada' => $now->copy()->subDay()->startOfDay()->addHours(8),
                'waktu_tutup_terjadwal' => $now->copy()->subDay()->startOfDay()->addHours(14)->addMinutes(30),
                'ditutup_pada' => $now->copy()->subDay()->startOfDay()->addHours(14)->addMinutes(30),
            ],
        );

        $demoVisits = [
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-001',
                'pasien_ref' => 'PASIEN-DEMO-001',
                'nama_pasien_snapshot' => 'Ayu Pratama',
                'session' => $sessionUmum,
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'nomor_urut' => 1,
                'kode_status' => 1,
                'jumlah_panggilan' => 0,
                'ada_resep' => null,
            ],
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-002',
                'pasien_ref' => 'PASIEN-DEMO-002',
                'nama_pasien_snapshot' => 'Bagas Nugraha',
                'session' => $sessionUmum,
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'nomor_urut' => 2,
                'kode_status' => 7,
                'jumlah_panggilan' => 2,
                'ada_resep' => null,
            ],
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-003',
                'pasien_ref' => 'PASIEN-DEMO-003',
                'nama_pasien_snapshot' => 'Citra Lestari',
                'session' => $sessionUmum,
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'nomor_urut' => 3,
                'kode_status' => 8,
                'jumlah_panggilan' => 3,
                'ada_resep' => null,
            ],
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-004',
                'pasien_ref' => 'PASIEN-DEMO-004',
                'nama_pasien_snapshot' => 'Dimas Saputra',
                'session' => $sessionUmum,
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'nomor_urut' => 4,
                'kode_status' => 2,
                'jumlah_panggilan' => 0,
                'ada_resep' => false,
            ],
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-005',
                'pasien_ref' => 'PASIEN-DEMO-005',
                'nama_pasien_snapshot' => 'Eka Wulandari',
                'session' => $sessionUmum,
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'nomor_urut' => 5,
                'kode_status' => 3,
                'jumlah_panggilan' => 0,
                'ada_resep' => true,
                'resep_ref' => 'RESEP-DEMO-005',
                'pembayaran_lunas_pada' => $now->copy()->subMinutes(25),
            ],
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-006',
                'pasien_ref' => 'PASIEN-DEMO-006',
                'nama_pasien_snapshot' => 'Farhan Akbar',
                'session' => $sessionUmum,
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'nomor_urut' => 6,
                'kode_status' => 4,
                'jumlah_panggilan' => 0,
                'ada_resep' => true,
                'resep_ref' => 'RESEP-DEMO-006',
                'pembayaran_lunas_pada' => $now->copy()->subMinutes(40),
                'obat_siap_pada' => $now->copy()->subMinutes(10),
            ],
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-007',
                'pasien_ref' => 'PASIEN-DEMO-007',
                'nama_pasien_snapshot' => 'Gita Maharani',
                'session' => $sessionUmum,
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'nomor_urut' => 7,
                'kode_status' => 5,
                'jumlah_panggilan' => 0,
                'ada_resep' => true,
                'resep_ref' => 'RESEP-DEMO-007',
                'pembayaran_lunas_pada' => $now->copy()->subHour(),
                'obat_siap_pada' => $now->copy()->subMinutes(30),
            ],
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-008',
                'pasien_ref' => 'PASIEN-DEMO-008',
                'nama_pasien_snapshot' => 'Hana Permata',
                'session' => null,
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'nomor_urut' => 8,
                'kode_status' => 6,
                'jumlah_panggilan' => 0,
                'ada_resep' => false,
                'pembayaran_lunas_pada' => $now->copy()->subMinutes(15),
            ],
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-009',
                'pasien_ref' => 'PASIEN-DEMO-009',
                'nama_pasien_snapshot' => 'Gita Maharani',
                'session' => $sessionGigi,
                'poli_kode_ref' => 'PG',
                'poli_nama_snapshot' => 'Poli Gigi',
                'nomor_urut' => 1,
                'kode_status' => 1,
                'jumlah_panggilan' => 0,
                'ada_resep' => null,
            ],
            [
                'kunjungan_ref' => 'KUNJUNGAN-DEMO-010',
                'pasien_ref' => 'PASIEN-DEMO-010',
                'nama_pasien_snapshot' => 'Iwan Santoso',
                'session' => $sessionLama,
                'poli_kode_ref' => 'PU',
                'poli_nama_snapshot' => 'Poli Umum',
                'nomor_urut' => 1,
                'kode_status' => 9,
                'jumlah_panggilan' => 0,
                'ada_resep' => null,
                'ticket_date' => $yesterday,
            ],
        ];

        foreach ($demoVisits as $index => $data) {
            $session = $data['session'];
            unset($data['session']);
            $ticketDate = $data['ticket_date'] ?? $today;
            unset($data['ticket_date']);
            $number = sprintf('%s-%03d', $data['poli_kode_ref'], $data['nomor_urut']);
            $createdAt = $ticketDate === $today
                ? $now->copy()->subMinutes(60 - ($index * 3))
                : $now->copy()->subDay()->startOfDay()->addHours(10);

            $visit = QueueVisit::query()->updateOrCreate(
                ['kunjungan_ref' => $data['kunjungan_ref']],
                [
                    ...$data,
                    'dokter_ref' => $session?->dokter_ref ?? 'DOKTER-DEMO-01',
                    'dokter_nama_snapshot' => $session?->dokter_nama_snapshot ?? 'Dr. Rina Demo',
                    'antrean_session_id' => $session?->id,
                    'nomor_antrean' => $number,
                    'tanggal_antrean' => $ticketDate,
                    'jenis_jaminan' => ['Umum', 'BPJS', 'Civitas UNISA'][$index % 3],
                    'ttv_tersimpan_pada' => $createdAt,
                    'rekam_medis_ref' => in_array($data['kode_status'], [2, 3, 4, 5, 6], true)
                        ? 'RM-DEMO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)
                        : null,
                    'pemeriksaan_tersimpan_pada' => in_array($data['kode_status'], [2, 3, 4, 5, 6], true)
                        ? $createdAt
                        : null,
                    'resep_ref' => $data['resep_ref'] ?? null,
                    'pembayaran_lunas_pada' => $data['pembayaran_lunas_pada'] ?? null,
                    'obat_siap_pada' => $data['obat_siap_pada'] ?? null,
                    'dimasukkan_kembali' => false,
                    'jumlah_cetak' => 1,
                    'created_at' => $createdAt,
                ],
            );

            QueueTicket::query()->updateOrCreate(
                ['antrean_visit_id' => $visit->id],
                [
                    'nomor_antrean' => $number,
                    'nama_klinik' => 'Klinik UNISA',
                    'poli_nama_snapshot' => $visit->poli_nama_snapshot,
                    'dokter_nama_snapshot' => $visit->dokter_nama_snapshot,
                    'kunjungan_ref' => $visit->kunjungan_ref,
                    'waktu_terbit' => $createdAt,
                    'jumlah_cetak' => 1,
                ],
            );

            $transitionChains = [
                1 => [[null, 1, 'TTV_TERSIMPAN', 'SIMULASI-REGISTRASI', 'REGISTRASI']],
                2 => [[null, 1, 'TTV_TERSIMPAN', 'SIMULASI-REGISTRASI', 'REGISTRASI'], [1, 7, 'PANGGIL_DOKTER', 'SIMULASI-DOKTER', 'DOKTER'], [7, 2, 'PEMERIKSAAN_SELESAI', 'SIMULASI-DOKTER', 'DOKTER']],
                3 => [[null, 1, 'TTV_TERSIMPAN', 'SIMULASI-REGISTRASI', 'REGISTRASI'], [1, 7, 'PANGGIL_DOKTER', 'SIMULASI-DOKTER', 'DOKTER'], [7, 2, 'PEMERIKSAAN_SELESAI', 'SIMULASI-DOKTER', 'DOKTER'], [2, 3, 'PEMBAYARAN_LUNAS', 'SIMULASI-KASIR', 'SISTEM']],
                4 => [[null, 1, 'TTV_TERSIMPAN', 'SIMULASI-REGISTRASI', 'REGISTRASI'], [1, 7, 'PANGGIL_DOKTER', 'SIMULASI-DOKTER', 'DOKTER'], [7, 2, 'PEMERIKSAAN_SELESAI', 'SIMULASI-DOKTER', 'DOKTER'], [2, 3, 'PEMBAYARAN_LUNAS', 'SIMULASI-KASIR', 'SISTEM'], [3, 4, 'OBAT_SIAP', 'SIMULASI-FARMASI', 'SISTEM']],
                5 => [[null, 1, 'TTV_TERSIMPAN', 'SIMULASI-REGISTRASI', 'REGISTRASI'], [1, 7, 'PANGGIL_DOKTER', 'SIMULASI-DOKTER', 'DOKTER'], [7, 2, 'PEMERIKSAAN_SELESAI', 'SIMULASI-DOKTER', 'DOKTER'], [2, 3, 'PEMBAYARAN_LUNAS', 'SIMULASI-KASIR', 'SISTEM'], [3, 4, 'OBAT_SIAP', 'SIMULASI-FARMASI', 'SISTEM'], [4, 5, 'PANGGIL_KE_LOKET', 'SIMULASI-APOTEKER', 'FARMASI']],
                6 => [[null, 1, 'TTV_TERSIMPAN', 'SIMULASI-REGISTRASI', 'REGISTRASI'], [1, 7, 'PANGGIL_DOKTER', 'SIMULASI-DOKTER', 'DOKTER'], [7, 2, 'PEMERIKSAAN_SELESAI', 'SIMULASI-DOKTER', 'DOKTER'], [2, 6, 'PEMBAYARAN_LUNAS_TANPA_OBAT', 'SIMULASI-KASIR', 'SISTEM']],
                7 => [[null, 1, 'TTV_TERSIMPAN', 'SIMULASI-REGISTRASI', 'REGISTRASI'], [1, 7, 'PANGGIL_DOKTER', 'SIMULASI-DOKTER', 'DOKTER']],
                8 => [[null, 1, 'TTV_TERSIMPAN', 'SIMULASI-REGISTRASI', 'REGISTRASI'], [1, 7, 'PANGGIL_DOKTER', 'SIMULASI-DOKTER', 'DOKTER'], [7, 8, 'DILEWATI_SETELAH_TIGA_PANGGILAN', 'SIMULASI-DOKTER', 'DOKTER']],
                9 => [[null, 1, 'TTV_TERSIMPAN', 'SIMULASI-REGISTRASI', 'REGISTRASI'], [1, 9, 'SESI_DITUTUP', 'SISTEM', 'SISTEM']],
            ];

            foreach ($transitionChains[(int) $visit->kode_status] as $step => [$from, $to, $trigger, $actor, $role]) {
                QueueStatusHistory::query()->firstOrCreate(
                    [
                        'antrean_visit_id' => $visit->id,
                        'status_asal' => $from,
                        'status_tujuan' => $to,
                        'pemicu' => $trigger,
                    ],
                    [
                        'kunjungan_ref' => $visit->kunjungan_ref,
                        'nomor_antrean' => $number,
                        'jenis_aksi' => 'STATUS',
                        'aktor_ref' => $actor,
                        'aktor_peran' => $role,
                        'waktu' => $createdAt->copy()->addMinutes($step),
                    ],
                );
            }

            $callNumbers = match ((int) $visit->kode_status) {
                7 => [1, 2],
                8 => [1, 2, 3],
                default => [],
            };

            foreach ($callNumbers as $callNumber) {
                QueueCallLog::query()->updateOrCreate(
                    [
                        'antrean_visit_id' => $visit->id,
                        'jenis_panggilan' => $callNumber === 1 ? 'PANGGIL' : 'PANGGIL_ULANG',
                        'nomor_penghitung' => $callNumber,
                    ],
                    [
                        'aktor_ref' => 'SIMULASI-DOKTER',
                        'status_audio' => 'SELESAI',
                        'waktu_panggil' => $createdAt->copy()->addMinutes($callNumber),
                    ],
                );
            }

            if ((int) $visit->kode_status === 5) {
                QueueCallLog::query()->updateOrCreate(
                    [
                        'antrean_visit_id' => $visit->id,
                        'jenis_panggilan' => 'PANGGIL_KE_LOKET',
                    ],
                    [
                        'aktor_ref' => 'SIMULASI-APOTEKER',
                        'status_audio' => 'SELESAI',
                        'waktu_panggil' => $createdAt->copy()->addMinutes(5),
                    ],
                );
            }
        }
    }
}
