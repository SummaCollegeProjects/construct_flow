@extends('layouts.app')

@section('content')
<h1>Project: {{ $project->name }}</h1>
<p>Code: {{ $project->project_code }}</p>
<p>Status: {{ $project->status }}</p>
<p>Startdatum: {{ $project->start_date->format('Y-m-d') }}</p>
<p>Stad: {{ $project->city?->name }}</p>
<a class="btn btn-secondary" href="{{ route('projects.edit', $project) }}">Project bewerken</a>
<form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger" type="submit">Project verwijderen</button>
</form>
<br>
<a class="btn" href="{{ route('projects.index') }}">Terug</a>
@endsection
