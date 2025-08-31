@extends('layouts.app')

@section('content')<br>

<h2>| Sve rezervacije |</h2>

<br>

    @if($rezervacije->isEmpty())
        <p>Nema rezervacija.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Korisnik</th>
                    <th>Auto</th>
                    <th>Datum od</th>
                    <th>Datum do</th>
                    <th>Ukupna cijena</th>
                    <th>Status</th>
                   
                    
                </tr>
            </thead>
            <tbody>
                @foreach($rezervacije as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->korisnik->ime }} ({{ $r->korisnik->email }})</td>
                        <td>{{ $r->auto->model }}</td>
                        <td>{{ $r->datum_pocetka }}</td>
                        <td>{{ $r->datum_zavrsetka }}</td>
                        <td>{{ $r->ukupna_cijena }} KM</td>
                        <td>
                    @if($r->status === 'na cekanju')
                        <form action="{{ route('admin.rezervacije.odobri', $r->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">Odobri</button>
                        </form>
                        <form action="{{ route('admin.rezervacije.odbij', $r->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger btn-sm">Odbij</button>
                        </form>
                    @else
                        {{ ucfirst($r->status) }}
                    @endif
                </td>

                        
                        
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
