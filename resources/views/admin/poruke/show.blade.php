@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Detalji poruke</h2>

    <div class="card mb-4">
        <div class="card-header">
            <strong>{{ $poruka->ime }}</strong> | {{ $poruka->email }}
        </div>
        <div class="card-body">
            <h5 class="card-title">{{ $poruka->predmet }}</h5>
            <p class="card-text">{{ $poruka->poruka }}</p>
            <small class="text-muted">Poslano: {{ $poruka->created_at->format('d.m.Y H:i') }}</small>
        </div>
    </div>

    @if($poruka->odgovoreno)
        <div class="card bg-light">
            <div class="card-header">Tvoj odgovor</div>
            <div class="card-body">
                <p>{{ $poruka->odgovor }}</p>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('admin.poruke.odgovori', $poruka->id) }}">
            @csrf
            <div class="form-group">
                <label for="odgovor">Odgovor:</label>
                <textarea name="odgovor" id="odgovor" rows="5" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-success mt-2">Pošalji odgovor</button>
        </form>
    @endif

    <a href="{{ route('admin.poruke.index') }}" class="btn btn-secondary mt-3">Nazad na listu</a>
</div>
@endsection
