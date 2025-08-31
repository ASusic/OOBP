@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Primljene poruke</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>  
                <th>Ime</th>
                <th>Email</th>
                <th>Predmet</th>
                <th>Datum</th>
                <th>Status</th>
                <th>Akcija</th>
            </tr>
        </thead>
        <tbody>
            @foreach($poruke as $poruka)
                <tr>
                    <td>{{ $poruka->ime }}</td>
                    <td>{{ $poruka->email }}</td>
                    <td>{{ $poruka->predmet }}</td>
                    <td>{{ $poruka->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        @if($poruka->odgovoreno)
                            <span class="badge badge-success">Odgovoreno</span>
                        @else
                            <span class="badge badge-warning">Nije odgovoreno</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.poruke.show', $poruka->id) }}" class="btn btn-sm btn-primary">
                            Pregledaj
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
