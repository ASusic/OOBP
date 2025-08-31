@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Vozila u kategoriji: {{ $kategorija->naziv }}</h1>

    <a href="{{ route('admin.kategorije.index') }}" class="btn btn-secondary mb-3">Nazad na kategorije</a>

    @if($auta->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Marka</th>
                    <th>Model</th>
                    <th>Godište</th>
                    <th>Cijena po danu</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>
                @foreach($auta as $auto)
                <tr>
                    <td>{{ $auto->id }}</td>
                    <td>{{ $auto->marka }}</td>
                    <td>{{ $auto->model }}</td>
                    <td>{{ $auto->godiste }}</td>
                    <td>{{ number_format($auto->cijena_po_danu, 2) }} KM</td>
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

        {{ $auta->links() }}
    @else
        <p>Nema vozila u ovoj kategoriji.</p>
    @endif
</div>
@endsection
