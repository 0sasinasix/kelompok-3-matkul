@extends('layouts.app')

@section('title', 'Dashboard Pendaftaran')

@section('content')
    <div class="mb-4">
        <div class="small text-clinic fw-semibold text-uppercase">Modul Kelompok 7</div>
        <h1 class="h3 mt-1 mb-0">Antrean Poliklinik</h1>
        <p class="text-secondary mt-2 mb-0">Pantau nomor aktif, terima pasien terlewat, dan kelola sinyal antrean dari modul pendaftaran.</p>
    </div>

    @if (app()->environment('local'))
        <div class="card content-card mb-4">
            <div class="card-body p-4">
                <h2 class="h5">Simulasi integrasi data kunjungan</h2>
                <p class="text-secondary">Form ini hanya menggantikan sinyal minimal dari modul Pendaftaran untuk uji lokal; data registrasi klinik dan TTV tidak dikelola di sini.</p>
                <form method="POST" action="{{ route('queue.registration.visits.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label" for="kunjungan_ref">ID kunjungan eksternal</label>
                        <input class="form-control" id="kunjungan_ref" name="kunjungan_ref" value="{{ old('kunjungan_ref') }}" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="pasien_ref">ID pasien eksternal (opsional)</label>
                        <input class="form-control" id="pasien_ref" name="pasien_ref" value="{{ old('pasien_ref') }}" maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nama_pasien">Nama pasien</label>
                        <input class="form-control" id="nama_pasien" name="nama_pasien" value="{{ old('nama_pasien') }}" maxlength="150" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="antrean_session_id">Sesi dokter hari ini</label>
                        <select class="form-select" id="antrean_session_id" name="antrean_session_id" required @disabled($sessions->isEmpty())>
                            <option value="">Pilih poli dan dokter</option>
                            @foreach ($sessions as $session)
                                <option value="{{ $session->id }}" @selected(old('antrean_session_id') == $session->id)>
                                    {{ $session->poli_nama_snapshot }} · {{ $session->dokter_nama_snapshot }} ({{ strtolower($session->status_sesi) }})
                                </option>
                            @endforeach
                        </select>
                        @if ($sessions->isEmpty())
                            <div class="form-text">Belum ada sesi hari ini yang dapat dipilih.</div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="jenis_jaminan">Jenis jaminan</label>
                        <select class="form-select" id="jenis_jaminan" name="jenis_jaminan" required>
                            <option value="">Pilih jenis jaminan</option>
                            @foreach (['Umum', 'BPJS', 'Civitas UNISA'] as $jaminan)
                                <option value="{{ $jaminan }}" @selected(old('jenis_jaminan') === $jaminan)>{{ $jaminan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit" @disabled($sessions->isEmpty())>Catat data kunjungan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card content-card mb-4">
            <div class="card-body p-4">
                <h2 class="h5">Kunjungan menunggu sinyal TTV</h2>
                <p class="text-secondary">Tekan tombol hanya setelah proses TTV eksternal tersimpan. Nomor poli diterbitkan satu kali per kunjungan.</p>
                @if ($visitsAwaitingTtv->isEmpty())
                    <p class="mb-0 text-secondary">Tidak ada kunjungan tanpa nomor antrean.</p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Pasien</th><th>ID kunjungan</th><th>Poli / dokter</th><th></th></tr></thead>
                            <tbody>
                                @foreach ($visitsAwaitingTtv as $visit)
                                    <tr>
                                        <td>{{ $visit->nama_pasien_snapshot }}</td>
                                        <td><code>{{ $visit->kunjungan_ref }}</code></td>
                                        <td>{{ $visit->session->poli_nama_snapshot }} · {{ $visit->session->dokter_nama_snapshot }}</td>
                                        <td class="text-end">
                                            <form method="POST" action="{{ route('queue.registration.visits.issue', $visit->kunjungan_ref) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-primary" type="submit">Simulasikan TTV tersimpan</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="card content-card mb-4">
        <div class="card-body p-4">
            <h2 class="h5">Antrean aktif</h2>
            @if ($activeVisits->isEmpty())
                <p class="mb-0 text-secondary">Belum ada nomor aktif di sesi hari ini.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Nomor</th><th>Pasien</th><th>Poli / dokter</th><th>Status</th><th>Masuk antrean</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($activeVisits as $visit)
                                <tr>
                                    <td class="fw-semibold">{{ $visit->nomor_antrean }}</td>
                                    <td>{{ $visit->nama_pasien_snapshot }}</td>
                                    <td>{{ $visit->poli_nama_snapshot }} · {{ $visit->dokter_nama_snapshot }}</td>
                                    <td><span class="badge text-bg-light">{{ $visit->status->nama_status }}</span></td>
                                    <td>{{ $visit->ttv_tersimpan_pada?->format('H:i') }}</td>
                                    <td class="text-end">
                                        @if ($visit->ticket)
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('queue.ticket.show', $visit->ticket) }}">Lihat struk</a>
                                        @endif
                                    </td>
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
                <p class="mb-0 text-secondary">Tidak ada pasien terlewat di sesi hari ini.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Nomor</th><th>Pasien</th><th>Poli / dokter</th><th>Cocokkan dengan struk</th></tr></thead>
                        <tbody>
                            @foreach ($missedVisits as $visit)
                                <tr>
                                    <td class="fw-semibold">{{ $visit->nomor_antrean }}</td>
                                    <td>{{ $visit->nama_pasien_snapshot }}</td>
                                    <td>{{ $visit->poli_nama_snapshot }} · {{ $visit->dokter_nama_snapshot }}</td>
                                    <td>
                                        @if (! $visit->dimasukkan_kembali && $visit->ticket)
                                            <form method="POST" action="{{ route('queue.registration.visits.reinsert', $visit) }}" class="row g-2">
                                                @csrf
                                                <div class="col-xl-5">
                                                    <label class="visually-hidden" for="visit-ref-{{ $visit->id }}">ID kunjungan pada struk</label>
                                                    <input class="form-control form-control-sm" id="visit-ref-{{ $visit->id }}" name="kunjungan_ref" placeholder="ID kunjungan pada struk" required>
                                                </div>
                                                <div class="col-xl-4">
                                                    <label class="visually-hidden" for="ticket-no-{{ $visit->id }}">Nomor antrean pada struk</label>
                                                    <input class="form-control form-control-sm" id="ticket-no-{{ $visit->id }}" name="nomor_antrean" placeholder="Nomor pada struk" required>
                                                </div>
                                                <div class="col-xl-3">
                                                    <button class="btn btn-sm btn-outline-primary w-100" type="submit">Masukan Lagi</button>
                                                </div>
                                            </form>
                                        @else
                                            <span class="text-secondary small">Sudah dimasukkan lagi atau struk tidak tersedia.</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
