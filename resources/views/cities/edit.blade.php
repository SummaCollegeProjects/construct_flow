@extends('layouts.app')

@section('content')
<h1>Stad bewerken</h1>
<form method="POST" action="{{ route('cities.update', $city) }}">
    @csrf
    @method('PUT')
    <label>Naam
        <input type="text" name="name" value="{{ old('name', $city->name) }}">
    </label>
    <button class="btn" type="submit">Opslaan</button>
</form>
<a class="btn btn-secondary" href="{{ route('cities.show', $city) }}">Terug</a>
@endsection
