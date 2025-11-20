@extends('layouts.app')

@section('title','New Play')

@section('content')
<div class="card p-4 bg-white text-dark">
    <h4>Create Play</h4>
    <form action="{{ route('plays.store') }}" method="POST">
@include('plays.form')
    </form>
</div>
@endsection
