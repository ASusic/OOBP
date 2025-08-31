@extends('layouts.app')

@section('content')
<div class="container mt-5">
    
    <h2>Registracija</h2>
    <br>

    {{-- Prikaz grešaka --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Prikaz uspješne poruke --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group mb-3">
            <label for="ime">Ime:</label>
            <input type="text" name="ime" class="form-control" value="{{ old('ime') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="prezime">Prezime (opcionalno):</label>
            <input type="text" name="prezime" class="form-control" value="{{ old('prezime') }}">
        </div>

        <div class="form-group mb-3">
            <label for="email">Email:</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="lozinka">Lozinka:</label>
            <input type="password" name="lozinka" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="lozinka_confirmation">Potvrdi lozinku:</label>
            <input type="password" name="lozinka_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Registruj se</button>
    </form>
</div>
@endsection
