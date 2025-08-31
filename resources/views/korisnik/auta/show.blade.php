@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('korisnik.auta.index') }}" class="btn btn-link mb-3">&larr; Nazad na vozila</a>

    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mb-3">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                @if(!empty($auto->slika))
                    <img src="{{ asset('storage/' . $auto->slika) }}" class="card-img-top" alt="{{ $auto->marka }} {{ $auto->model }}">
                @endif
                <div class="card-body">
                    <h3 class="card-title">{{ $auto->marka }} {{ $auto->model }}</h3>
                    <p class="mb-1">Godište: {{ $auto->godiste }}</p>
                    <p class="mb-1">Kategorija: {{ optional($auto->kategorija)->naziv }}</p>
                    <p class="fw-bold">{{ number_format($auto->cijena_po_danu, 2) }} KM / dan</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="mb-3">Rezerviši vozilo</h4>
                    <form method="POST" action="{{ route('korisnik.auta.rezervisi', $auto->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="datum_pocetka" class="form-label">Datum od</label>
                            <input type="date" id="datum_pocetka" name="datum_pocetka" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="datum_zavrsetka" class="form-label">Datum do</label>
                            <input type="date" id="datum_zavrsetka" name="datum_zavrsetka" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Pošalji zahtjev</button>
                    </form>
                    <p class="text-muted mt-3 small">
                        * Nakon slanja zahtjeva, admin potvrđuje ili odbija rezervaciju.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
