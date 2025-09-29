@extends('layouts.app')

@section('content')
<h1>Projecten</h1>
<a class="btn" href="{{ route('projects.create') }}">Project toevoegen</a>
<table>
    <thead>
        <tr>
            <th>Code</th>
            <th>Naam</th>
            <th>Status</th>
            <th>Startdatum</th>
            <th>Stad</th>
            <th>Acties</th>
        </tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
            <tr>
                <td>{{ $project->project_code }}</td>
                <td><a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a></td>
                <td>{{ $project->status }}</td>
                <td>{{ $project->start_date->format('Y-m-d') }}</td>
                <td>{{ $project->city?->name }}</td>
                <td>
                    <a class="btn btn-secondary" href="{{ route('projects.edit', $project) }}">Bewerken</a>
                    <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline">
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
