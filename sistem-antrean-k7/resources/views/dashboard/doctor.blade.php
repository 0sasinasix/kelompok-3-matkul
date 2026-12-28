@extends('layouts.app')

@section('title', 'Dashboard Dokter')

@section('content')
    <div class="mb-4">
        <div class="small text-clinic fw-semibold text-uppercase">Modul Kelompok 7</div>
        <h1 class="h3 mt-1 mb-0">Antrean Poliklinik</h1>
        <p class="text-secondary mt-2 mb-0">Panggilan pasien mengikuti sesi dokter dan urutan TTV tersimpan.</p>
    </div>

    @if (! $session)
        <div class="alert alert-warning" role="status">Belum ada sesi poli hari ini yang terhubung ke identitas dokter ini.</div>
    @else
        <div class="card content-card mb-4">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between gap-2">
                <div>
                    <div class="small text-secondary">Sesi dokter</div>
                    <h2 class="h5 mb-1">{{ $session->poli_nama_snapshot }} · {{ $session->dokter_nama_snapshot }}</h2>
                    <div class="text-secondary">{{ $session->tanggal_praktik->format('d-m-Y') }} · {{ substr($session->jam_mulai, 0, 5) }}–{{ substr($session->jam_selesai, 0, 5) }}</div>
                </div>
                <div><span class="badge {{ $session->status_sesi === 'TERBUKA' ? 'text-bg-success' : 'text-bg-warning' }}">{{ $session->status_sesi }}</span></div>
            </div>
        </div>

        <div class="card content-card mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3">
                    <div>
                        <h2 class="h5">Pasien sedang dipanggil</h2>
                        @if ($currentVisit)
                            <div class="display-6 fw-semibold text-clinic">{{ $currentVisit->nomor_antrean }}</div>
                            <div class="fs-5">{{ $currentVisit->nama_pasien_snapshot }}</div>
                            <div class="text-secondary">TTV tersimpan {{ $currentVisit->ttv_tersimpan_pada?->format('d-m-Y H:i') }}</div>
                            <div class="small text-secondary">Nilai TTV rinci tetap di modul sumber dan belum ditarik pada simulasi integrasi ini.</div>
                            <div class="mt-2">Jumlah panggilan: <strong>{{ $currentVisit->jumlah_panggilan }}/3</strong></div>
                        @else
                            <p class="text-secondary mb-0">Belum ada pasien yang sedang dipanggil.</p>
                        @endif
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @if ($session->status_sesi === 'TERBUKA')
                            <form method="POST" action="{{ route('queue.doctor.call') }}">
                                @csrf
                                <button class="btn btn-primary" type="submit" @disabled($currentVisit && $currentVisit->jumlah_panggilan >= 3 || ! $currentVisit && $waitingVisits->isEmpty())>
                                    {{ $currentVisit ? 'Panggil Ulang' : 'Panggil Pasien Berikutnya' }}
                                </button>
                            </form>
                            @if ($currentVisit)
                                <form method="POST" action="{{ route('queue.doctor.skip') }}">
                                    @csrf
                                    <button class="btn btn-outline-danger" type="submit" @disabled($currentVisit->jumlah_panggilan !== 3)>Lewati</button>
                                </form>
                                <form method="POST" action="{{ route('queue.doctor.complete') }}">
                                    @csrf
                                    <button class="btn btn-success" type="submit" @disabled(! $currentVisit->pemeriksaan_tersimpan_pada)>Selesai / Simpan</button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>

                @if ($currentVisit && ! $currentVisit->pemeriksaan_tersimpan_pada && app()->environment('local'))
                    <div class="border-top mt-4 pt-3">
                        <h3 class="h6">Simulasi sinyal modul Rekam Medis</h3>
                        <p class="small text-secondary">Sinyal ini hanya menyimpan referensi dan status resep yang diperlukan antrean; catatan klinis tetap di luar modul ini.</p>
                        <form method="POST" action="{{ route('queue.doctor.examination-signal') }}" class="row g-2 align-items-end">
                            @csrf
                            <div class="col-md-4">
                                <label class="form-label" for="rekam_medis_ref">ID rekam medis eksternal</label>
                                <input class="form-control" id="rekam_medis_ref" name="rekam_medis_ref" maxlength="100" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="ada_resep">Resep tersimpan?</label>
                                <select class="form-select" id="ada_resep" name="ada_resep" required>
                                    <option value="">Pilih</option>
                                    <option value="0">Tidak ada resep</option>
                                    <option value="1">Ada resep</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="resep_ref">ID resep eksternal (jika ada)</label>
                                <input class="form-control" id="resep_ref" name="resep_ref" maxlength="100">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-outline-primary w-100" type="submit">Terima sinyal</button>
                            </div>
                        </form>
                    </div>
                @elseif ($currentVisit && $currentVisit->pemeriksaan_tersimpan_pada)
                    <div class="alert alert-success mt-3 mb-0 py-2">
                        Rekam pemeriksaan tersimpan · {{ $currentVisit->ada_resep ? 'Resep ' . $currentVisit->resep_ref : 'Tanpa resep' }}.
                    </div>
                @elseif ($currentVisit)
                    <div class="small text-secondary mt-3">Selesai / Simpan aktif setelah menerima sinyal rekam pemeriksaan dari modul terkait.</div>
                @endif
            </div>
        </div>

        <div class="card content-card mb-4">
            <div class="card-body p-4">
                <h2 class="h5">Menunggu dipanggil</h2>
                @if ($waitingVisits->isEmpty())
                    <p class="text-secondary mb-0">Tidak ada pasien menunggu.</p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Urutan</th><th>Nomor</th><th>Pasien</th><th>TTV tersimpan</th></tr></thead>
                            <tbody>
                                @foreach ($waitingVisits as $index => $visit)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="fw-semibold">{{ $visit->nomor_antrean }}</td>
                                        <td>{{ $visit->nama_pasien_snapshot }}</td>
                                        <td>{{ $visit->ttv_tersimpan_pada?->format('H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="card content-card">
            <div class="card-body p-4">
                <h2 class="h5">Pasien terlewat</h2>
                @if ($missedVisits->isEmpty())
                    <p class="text-secondary mb-0">Tidak ada pasien terlewat pada sesi ini.</p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Nomor</th><th>Pasien</th><th>Jumlah panggilan</th></tr></thead>
                            <tbody>
                                @foreach ($missedVisits as $visit)
                                    <tr>
                                        <td class="fw-semibold">{{ $visit->nomor_antrean }}</td>
                                        <td>{{ $visit->nama_pasien_snapshot }}</td>
                                        <td>{{ $visit->jumlah_panggilan }}/3</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection
