@extends('layouts.app')

@section('title',$play->title)

@section('content')
<div class="card p-4 bg-white text-dark">
    <h3>{{ $play->title }}</h3>
    <p><strong>Author:</strong> {{ $play->author }}</p>
    <p><strong>Genre:</strong> {{ $play->genre }}</p>
    <p><strong>Duration:</strong> {{ $play->duration_minutes }} mins</p>
    <p>{{ $play->description }}</p>

    <a href="{{ route('plays.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
