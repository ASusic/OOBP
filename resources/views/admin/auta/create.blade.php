@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Dodaj novo vozilo</h1>

    <form action="{{ route('admin.auta.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="marka" class="form-label">Marka</label>
            <input type="text" class="form-control" id="marka" name="marka" value="{{ old('marka') }}" required>
        </div>

        <div class="mb-3">
            <label for="model" class="form-label">Model</label>
            <input type="text" class="form-control" id="model" name="model" value="{{ old('model') }}" required>
        </div>

        <div class="mb-3">
            <label for="godiste" class="form-label">Godište</label>
            <input type="number" class="form-control" id="godiste" name="godiste" value="{{ old('godiste') }}" required>
        </div>

        <div class="mb-3">
            <label for="cijena_po_danu" class="form-label">Cijena po danu (KM)</label>
            <input type="number" step="0.01" class="form-control" id="cijena_po_danu" name="cijena_po_danu" value="{{ old('cijena_po_danu') }}" required>
        </div>

        <div class="mb-3">
            <label for="kategorija_id" class="form-label">Kategorija</label>
            <select class="form-select" id="kategorija_id" name="kategorija_id" required>
                <option value="">-- Odaberite kategoriju --</option>
                @foreach($kategorije as $kategorija)
                    <option value="{{ $kategorija->id }}" {{ old('kategorija_id') == $kategorija->id ? 'selected' : '' }}>
                        {{ $kategorija->naziv }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- NOVO: slika --}}
        <div class="mb-3">
            <label for="slika" class="form-label">Slika (JPG/PNG/WEBP, do 2MB)</label>
            <input type="file" class="form-control" id="slika" name="slika" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Sačuvaj</button>
        <a href="{{ route('admin.auta.index') }}" class="btn btn-secondary">Otkaži</a>
    </form>
</div>
@endsection
