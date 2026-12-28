@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="mb-4">
        <div class="small text-clinic fw-semibold text-uppercase">Area petugas</div>
        <h1 class="h3 mt-1 mb-0">{{ $title }}</h1>
    </div>

    <div class="card content-card">
        <div class="card-body p-4">
            <h2 class="h5">Kerangka tahap autentikasi</h2>
            <p class="text-secondary mb-0">{{ $description }}</p>
        </div>
    </div>
@endsection
