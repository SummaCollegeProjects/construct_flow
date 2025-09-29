@extends('layouts.app')

@section('content')
<h1>Project bewerken</h1>
<form method="POST" action="{{ route('projects.update', $project) }}">
    @csrf
    @method('PUT')
    <label>Code
        <input type="text" name="project_code" value="{{ old('project_code', $project->project_code) }}">
    </label>
    <label>Naam
        <input type="text" name="name" value="{{ old('name', $project->name) }}">
    </label>
    <label>Status
        <select name="status">
            @foreach(['planned','active','on_hold','completed','cancelled'] as $status)
                <option value="{{ $status }}" @selected(old('status', $project->status)===$status)>{{ $status }}</option>
            @endforeach
        </select>
    </label>
    <label>Startdatum
        <input type="date" name="start_date" value="{{ old('start_date', $project->start_date->format('Y-m-d')) }}">
    </label>
    <label>Stad
        <select name="city_id">
            @foreach($cities as $city)
                <option value="{{ $city->id }}" @selected(old('city_id', $project->city_id)==$city->id)>{{ $city->name }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn" type="submit">Opslaan</button>
</form>
<a class="btn btn-secondary" href="{{ route('projects.show', $project) }}">Terug</a>
@endsection
