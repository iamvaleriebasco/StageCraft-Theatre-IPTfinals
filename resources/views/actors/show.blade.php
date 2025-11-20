@extends('layouts.app')

@section('title', $actor->first_name . ' ' . $actor->last_name)

@section('content')
<div class="card p-4 bg-white text-dark">
    <h3>{{ $actor->first_name }} {{ $actor->last_name }}</h3>
    <p><strong>Birth Date:</strong> {{ $actor->birth_date ?? '—' }}</p>
    <p><strong>Phone:</strong> {{ $actor->phone ?? '—' }}</p>
    <p><strong>Email:</strong> {{ $actor->email ?? '—' }}</p>
    <p><strong>Bio:</strong> {{ $actor->bio ?? '—' }}</p>

    <a href="{{ route('actors.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
