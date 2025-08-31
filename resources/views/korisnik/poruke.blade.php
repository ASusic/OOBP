@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Moje poruke</h2>

    @if($poruke->isEmpty())
        <p>Nemate poslanih poruka.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Datum</th>
                    <th>Poruka</th>
                    <th>Odgovor admina</th>
                </tr>
            </thead>
            <tbody>
                @foreach($poruke as $poruka)
                <tr>
                    <td>{{ $poruka->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $poruka->poruka }}</td>
                    <td>
                        @if($poruka->odgovor)
                            {{ $poruka->odgovor }}
                        @else
                            <em>Admin još nije odgovorio</em>
                        @endif
                    </td>
                    <td>
            <form action="{{ route('korisnik.poruke.destroy', $poruka->id) }}" method="POST" onsubmit="return confirm('Jeste li sigurni da želite obrisati ovu poruku?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Obriši</button>
            </form>
        </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
