@extends('layouts.app')

@section('content')
<div class="container">
    <br>
    <h2>Dodaj novu kategoriju</h2>
    
    <form action="{{ route('admin.kategorije.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <br>
            <label>Naziv kategorije:</label>
            <br>
            <input type="text" name="naziv" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Spremi</button>
        <a href="{{ route('admin.kategorije.index') }}" class="btn btn-secondary">Odustani</a>
    </form>
</div>
@endsection