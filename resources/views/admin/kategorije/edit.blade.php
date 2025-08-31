@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Uredi kategoriju</h2>
    
    <form action="{{ route('admin.kategorije.update', $kategorija->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Naziv kategorije:</label>
            <input type="text" name="naziv" class="form-control" value="{{ $kategorija->naziv }}" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Ažuriraj</button>
        <a href="{{ route('admin.kategorije.index') }}" class="btn btn-secondary">Odustani</a>
    </form>
</div>
@endsection