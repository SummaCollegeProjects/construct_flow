@extends('layouts.app')

@section('content')
<h1>Stad toevoegen</h1>
<form method="POST" action="{{ route('cities.store') }}">
    @csrf
    <label>Naam
        <input type="text" name="name" value="{{ old('name') }}">
    </label>
    <button class="btn" type="submit">Opslaan</button>
</form>
<a class="btn btn-secondary" href="{{ route('cities.index') }}">Terug</a>
@endsection
