@extends('layouts.app')

@section('content')
<div class="container">
    
    <br>

<h2>Upravljanje kategorijama</h2>

<br>

<a href="{{ route('admin.kategorije.create') }}" class="btn btn-primary mb-3">Dodaj novu kategoriju</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Naziv</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kategorije as $kategorija)
            <tr>
                <td>{{ $kategorija->id }}</td>
                <td>{{ $kategorija->naziv }}</td>
                <td>
                    <a href="{{ route('admin.kategorije.edit', $kategorija->id) }}" class="btn btn-sm btn-warning">Uredi</a>
                    <form action="{{ route('admin.kategorije.destroy', $kategorija->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Jeste li sigurni?')">Obriši</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection