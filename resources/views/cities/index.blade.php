@extends('layouts.app')

@section('content')
<h1>Steden</h1>
<a class="btn" href="{{ route('cities.create') }}">Stad toevoegen</a>
<table>
    <thead>
        <tr>
            <th>Naam</th>
            <th># Projecten</th>
            <th>Acties</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cities as $city)
            <tr>
                <td><a href="{{ route('cities.show', $city) }}">{{ $city->name }}</a></td>
                <td>{{ $city->projects_count }}</td>
                <td>
                    <a class="btn btn-secondary" href="{{ route('cities.edit', $city) }}">Bewerken</a>
                    <form action="{{ route('cities.destroy', $city) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Verwijderen</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
