@extends('layouts.app')

@section('title','New Actor')

@section('content')
<div class="card p-4 bg-white text-dark">
    <h4>Create Actor</h4>
    <form action="{{ route('actors.store') }}" method="POST">
    @include('actors.form')
    </form>
</div>
@endsection
