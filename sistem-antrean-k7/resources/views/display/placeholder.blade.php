@extends('layouts.app')

@section('title', 'Display Antrean')

@section('content')
    @php
        $polies = [
            ['name' => 'Poli Umum', 'current' => 'PU-005', 'next' => 'PU-006', 'theme' => 'general', 'icon' => '+'],
            ['name' => 'Poli Gigi', 'current' => 'PG-003', 'next' => 'PG-004', 'theme' => 'dental', 'icon' => '✦'],
            ['name' => 'Poli Fisioterapi', 'current' => 'PF-001', 'next' => 'PF-002', 'theme' => 'physio', 'icon' => '♡'],
        ];
        $pharmacyWaiting = ['NR016', 'NR017', 'NR018', 'NR019'];
    @endphp

    <section class="queue-display" aria-label="Display antrean Klinik UNISA">
        <h1 class="visually-hidden">Display Antrean Klinik UNISA</h1>

        <header class="queue-display__header">
            <div class="queue-display__brand">
                <span class="queue-display__brand-mark" aria-hidden="true">+</span>
                <span class="queue-display__brand-copy">
                    <strong>KLINIK UNISA</strong>
                    <small>LAYANAN KESEHATAN TERPADU</small>
                </span>
            </div>
            <div class="queue-display__clock" aria-label="Waktu saat ini">
                <span data-live-date>{{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
                <strong data-live-clock>{{ now()->format('H:i:s') }}</strong>
                <span class="queue-display__timezone">WIB</span>
            </div>
        </header>

        <section class="queue-display__polies" aria-label="Antrean poliklinik">
            @foreach ($polies as $poli)
                <article class="queue-display__poli queue-display__poli--{{ $poli['theme'] }}">
                    <header class="queue-display__poli-header">
                        <span class="queue-display__poli-icon" aria-hidden="true">{{ $poli['icon'] }}</span>
                        <h2>{{ $poli['name'] }}</h2>
                    </header>
                    <div class="queue-display__poli-body">
                        <div class="queue-display__label-row">
                            <span>NOMOR SAAT INI</span>
                            <span class="queue-display__sound" aria-label="Pengumuman suara tersedia">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M4 9v6h4l5 4V5L8 9H4Z"></path>
                                    <path d="M16 9a4 4 0 0 1 0 6M18.5 6.5a8 8 0 0 1 0 11"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="queue-display__current queue-display__current--{{ $poli['theme'] }}">
                            {{ $poli['current'] }}
                        </div>
                        <div class="queue-display__serving">
                            <span aria-hidden="true"></span>
                            Sedang Dilayani
                        </div>
                        <div class="queue-display__next">
                            <span>BERIKUTNYA</span>
                            <strong>{{ $poli['next'] }}</strong>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="queue-display__pharmacy" aria-label="Antrean obat non racik">
            <header class="queue-display__pharmacy-header">
                <span class="queue-display__pharmacy-icon" aria-hidden="true">Rx</span>
                <h2>ANTREAN OBAT NON RACIK</h2>
            </header>
            <div class="queue-display__pharmacy-body">
                <article class="queue-display__pharmacy-current">
                    <div class="queue-display__label-row">
                        <span class="queue-display__pharmacy-serving">
                            <span class="queue-display__sound" aria-label="Pengumuman suara tersedia">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M4 9v6h4l5 4V5L8 9H4Z"></path>
                                    <path d="M16 9a4 4 0 0 1 0 6M18.5 6.5a8 8 0 0 1 0 11"></path>
                                </svg>
                            </span>
                            SEDANG DIPANGGIL
                        </span>
                    </div>
                    <strong class="queue-display__pharmacy-number">PU-005</strong>
                </article>

                <div class="queue-display__pharmacy-waiting">
                    <h3>MENUNGGU</h3>
                    <div class="queue-display__pharmacy-grid">
                        @foreach ($pharmacyWaiting as $number)
                            <div class="queue-display__pharmacy-ticket">{{ $number }}</div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </section>

    <script>
        (() => {
            const dateElement = document.querySelector('[data-live-date]');
            const clockElement = document.querySelector('[data-live-clock]');
            const dateFormatter = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                timeZone: 'Asia/Jakarta',
            });
            const clockFormatter = new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hourCycle: 'h23',
                timeZone: 'Asia/Jakarta',
            });

            const updateClock = () => {
                const now = new Date();
                dateElement.textContent = dateFormatter.format(now);
                clockElement.textContent = clockFormatter.format(now);
            };

            updateClock();
            window.setInterval(updateClock, 1000);
        })();
    </script>
@endsection
