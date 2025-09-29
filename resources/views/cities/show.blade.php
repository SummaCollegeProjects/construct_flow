@extends('layouts.app')

@section('content')
<h1>Stad: {{ $city->name }}</h1>
<h3>Projecten</h3>
<ul>
@foreach($city->projects as $project)
    <li><a href="{{ route('projects.show', $project) }}">{{ $project->name }} ({{ $project->status }})</a></li>
@endforeach
</ul>
<a class="btn btn-secondary" href="{{ route('cities.edit', $city) }}">Stad bewerken</a>
<form action="{{ route('cities.destroy', $city) }}" method="POST" style="display:inline">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger" type="submit">Stad verwijderen</button>
</form>
<br>
<a class="btn" href="{{ route('cities.index') }}">Terug</a>
@endsection
