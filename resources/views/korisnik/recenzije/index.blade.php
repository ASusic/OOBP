@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Moje recenzije</h2>
    
    @if($recenzije->isEmpty())
    <div class="alert alert-info">
        Još niste ostavili nijednu recenziju.
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Auto</th>
                    <th>Ocjena</th>
                    <th>Komentar</th>
                    <th>Datum</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recenzije as $recenzija)
                <tr>
                    <td>{{ $recenzija->auto->model }}</td>
                    <td>
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star{{ $i <= $recenzija->ocjena ? ' text-warning' : ' text-secondary' }}"></i>
                        @endfor
                    </td>
                    <td>{{ $recenzija->komentar }}</td>
                    <td>{{ $recenzija->created_at->format('d.m.Y.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection