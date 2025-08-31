@extends('layouts.app')

@section('content')
<div class="container">
    <br>
    <h2>Prijava</h2>
    <br>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required />
        </div>
        <div class="form-group">
            <label>Lozinka:</label>
            <input type="password" name="password" class="form-control" required />
        </div>
        <button type="submit" class="btn btn-primary">Prijavi se</button>
    </form>
</div>
@endsection
