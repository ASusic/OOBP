@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Sve recenzije</h3>

    <form method="GET" action="{{ route('recenzije.public') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Auto</label>
            <select name="auto_id" class="form-select">
                <option value="">— Svi automobili —</option>
                @foreach($auti as $a)
                    <option value="{{ $a->id }}" {{ request('auto_id') == $a->id ? 'selected' : '' }}>
                        {{ $a->marka }} {{ $a->model }} {{ $a->godiste }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Minimalna ocjena</label>
            <select name="min_ocjena" class="form-select">
                <option value="">— Bilo koja —</option>
                @for($i=5; $i>=1; $i--)
                    <option value="{{ $i }}" {{ request('min_ocjena') == $i ? 'selected' : '' }}>
                        {{ str_repeat('★', $i) }} ({{ $i }}+)
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Sortiraj</label>
            <select name="sort" class="form-select">
                <option value="">Najnovije</option>
                <option value="najvise"  {{ request('sort')==='najvise'  ? 'selected' : '' }}>Najviše ocijenjene</option>
                <option value="najmanje" {{ request('sort')==='najmanje' ? 'selected' : '' }}>Najniže ocijenjene</option>
            </select>
        </div>
        <div class="col-12 d-flex justify-content-end">
            <a href="{{ route('recenzije.public') }}" class="btn btn-outline-secondary me-2">Reset</a>
            <button class="btn btn-primary">Primijeni</button>
        </div>
    </form>

    @forelse($recenzije as $r)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="mb-1">{{ $r->auto->marka }} {{ $r->auto->model }} {{ $r->auto->godiste }}</h5>
                        <div class="text-warning">
                            @for($i=1; $i<=5; $i++)
                                <span class="{{ $i <= $r->ocjena ? '' : 'text-muted' }}">★</span>
                            @endfor
                            <small class="text-muted ms-2">{{ $r->ocjena }}/5</small>
                        </div>
                    </div>
                    <small class="text-muted">{{ $r->created_at?->format('d.m.Y. H:i') }}</small>
                </div>
                <p class="mt-3 mb-0">{{ $r->komentar }}</p>
                <div class="mt-2 text-muted">
                    <small>
                        @if($r->korisnik)
                            Recenzent: {{ $r->korisnik->ime ?? ('Korisnik #'.$r->korisnik_id) }}
                        @else
                            Korisnik #{{ $r->korisnik_id }}
                        @endif
                    </small>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">Još nema recenzija.</div>
    @endforelse

    <div class="mt-3">
        {{ $recenzije->links() }}
    </div>
</div>
@endsection
