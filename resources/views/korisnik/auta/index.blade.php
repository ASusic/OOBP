@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Dostupna vozila</h1>

    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mb-3">{{ session('error') }}</div>
    @endif

    <div class="row">
        @forelse($auta as $auto)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if(!empty($auto->slika))
                        <img src="{{ asset('storage/' . $auto->slika) }}" class="card-img-top" alt="{{ $auto->marka }} {{ $auto->model }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $auto->marka }} {{ $auto->model }}</h5>
                        <p class="mb-1">Godište: {{ $auto->godiste }}</p>
                        <p class="mb-1">Kategorija: {{ optional($auto->kategorija)->naziv }}</p>
                        <p class="fw-bold mb-3">{{ number_format($auto->cijena_po_danu, 2) }} KM / dan</p>
                        <a href="{{ route('korisnik.auta.show', $auto->id) }}" class="btn btn-primary w-100">
                            Detalji &amp; Rezervacija
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p>Nema dostupnih vozila.</p>
        @endforelse
    </div>
</div>
@endsection
