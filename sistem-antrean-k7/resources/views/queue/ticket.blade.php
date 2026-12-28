@extends('layouts.app')

@section('title', 'Struk Antrean')

@section('content')
    <div class="mx-auto" style="max-width: 36rem">
        <div class="card content-card ticket-card">
            <div class="card-body p-4 p-md-5 text-center">
                <div class="small text-uppercase text-secondary">Klinik UNISA</div>
                <h1 class="h4 mt-2">Struk Antrean Poliklinik</h1>
                <div class="display-3 fw-bold text-clinic my-4">{{ $ticket->nomor_antrean }}</div>
                <div class="text-start border-top pt-3">
                    <div class="d-flex justify-content-between gap-3 py-1"><span>Pasien</span><strong>{{ $ticket->visit->nama_pasien_snapshot }}</strong></div>
                    <div class="d-flex justify-content-between gap-3 py-1"><span>Poli</span><strong>{{ $ticket->poli_nama_snapshot }}</strong></div>
                    <div class="d-flex justify-content-between gap-3 py-1"><span>Dokter</span><strong>{{ $ticket->dokter_nama_snapshot }}</strong></div>
                    <div class="d-flex justify-content-between gap-3 py-1"><span>ID kunjungan</span><code>{{ $ticket->kunjungan_ref }}</code></div>
                    <div class="d-flex justify-content-between gap-3 py-1"><span>Waktu terbit</span><strong>{{ $ticket->waktu_terbit->format('d-m-Y H:i') }}</strong></div>
                </div>
                <p class="small text-secondary mt-4 mb-0">Simpan struk ini untuk pencocokan kunjungan dan layanan berikutnya.</p>
                <div class="d-flex justify-content-center gap-2 mt-4 no-print">
                    <a class="btn btn-outline-secondary" href="{{ route('dashboard.registration') }}">Kembali</a>
                    <form method="POST" action="{{ route('queue.ticket.print', $ticket) }}">
                        @csrf
                        <button class="btn btn-primary" type="submit">{{ $ticket->jumlah_cetak > 0 ? 'Cetak Ulang Struk' : 'Cetak Struk' }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if (session('print_receipt'))
        <script>
            window.addEventListener('load', () => window.print());
        </script>
    @endif
@endsection
