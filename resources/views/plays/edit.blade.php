@extends('layouts.app')

@section('title','Edit Play')

@section('content')
<div class="card p-4 bg-white text-dark">
    <h4>Edit Play</h4>
    <form action="{{ route('plays.update', $play) }}" method="POST">
@method('PUT')
@include('plays.form')
    </form>
</div>
@endsection
