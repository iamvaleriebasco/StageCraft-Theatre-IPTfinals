@extends('layouts.app')

@section('title','Edit Actor')

@section('content')
<div class="card p-4 bg-white text-dark">
    <h4>Edit Actor</h4>
    <form action="{{ route('actors.update', $actor) }}" method="POST">
    @method('PUT')
    @include('actors.form')
    </form>
</div>
@endsection
