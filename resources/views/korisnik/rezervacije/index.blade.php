@extends('layouts.app')

@section('content')
<br>
<h2>Moje rezervacije</h2>
<br>

@if($rez->isEmpty())
    <p>Nemate rezervacija.</p>
@else
    <table class="table">
        <thead>
            <tr>
                <th>Marka</th>
                <th>Model</th>
                <th>Datum od</th>
                <th>Datum do</th>
                <th>Status</th>
                <th>Ukupna cijena</th>
                <th>Akcija</th> 
            </tr>
        </thead>
        <tbody>
            @foreach($rez as $r)
                <tr>
                    <td>{{ $r->auto->marka }}</td>
                    <td>{{ $r->auto->model }}</td>
                    <td>{{ $r->datum_pocetka }}</td>
                    <td>{{ $r->datum_zavrsetka }}</td>
                    <td>{{ $r->status }}</td>
                    <td>{{ $r->ukupna_cijena }} KM</td>
                    <td>
                        @if($r->status === 'odobrena' && !$r->recenzija)
                            <a href="{{ route('recenzije.create', $r->id) }}" class="btn btn-sm btn-warning">
                                Ostavi recenziju
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
