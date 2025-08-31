@extends('layouts.app')

@section('content')
<div class="container">
    <br>
    <h1>Lista automobila</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<br>
    <a href="{{ route('admin.auta.create') }}" class="btn btn-primary mb-3">Dodaj novo vozilo</a>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Slika</th> {{-- <= NOVO --}}
                <th>Marka</th>
                <th>Model</th>
                <th>Godište</th>
                <th>Cijena po danu</th>
                <th>Kategorija</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody>
            @foreach($auta as $auto)
            <tr>
                <td>{{ $auto->id }}</td>
                <td style="width:110px;">
                    @if($auto->slika)
                        <img src="{{ asset('storage/'.$auto->slika) }}" alt="Slika vozila" style="height:70px; width:auto; border-radius:6px;">
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>{{ $auto->marka }}</td>
                <td>{{ $auto->model }}</td>
                <td>{{ $auto->godiste }}</td>
                <td>{{ number_format($auto->cijena_po_danu, 2) }} KM</td>
                <td>{{ $auto->kategorija->naziv ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.auta.edit', $auto->id) }}" class="btn btn-sm btn-warning">Uredi</a>

                    <form action="{{ route('admin.auta.destroy', $auto->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Jeste li sigurni da želite obrisati ovo vozilo?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">Obriši</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
