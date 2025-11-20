@extends('layouts.app')

@section('title','Welcome')

@section('content')

    <div class="hero text-center text-light">
    <div class="container">
        <h1 class="display-4">
        ˚★ The StageCraft Studio ★˚</h1>
        <p class="lead muted-ghost">Plays. Castings. Performances</p>

        <div class="mt-4">
        <a href="{{ route('plays.index') }}" class="btn btn-lg btn-primary me-2">View Plays</a>
        <a href="{{ route('performances.index') }}" class="btn btn-lg btn-outline-light">Upcoming Performances</a>
        </div>
    </div>
    </div>

    <div class="row g-4 mt-5">
    <div class="col-md-4">
        <div class="card p-3 bg-white text-dark">
        <div class="card-body">
            <h5 class="card-title">Create a Play</h5>
            <p class="card-text">Add scripts and metadata for a play.</p>
            <a href="{{ route('plays.create') }}" class="btn btn-sm btn-primary">Create Play</a>
        </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 bg-white text-dark">
        <div class="card-body">
            <h5 class="card-title">Schedule Performance</h5>
            <p class="card-text">Schedule dates and manage ticketing info.</p>
            <a href="{{ route('performances.create') }}" class="btn btn-sm btn-primary">New Performance</a>
        </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 bg-white text-dark">
        <div class="card-body">
            <h5 class="card-title">Manage Cast</h5>
            <p class="card-text">Create & edit actors and their roles.</p>
            <a href="{{ route('actors.index') }}" class="btn btn-sm btn-primary">View Actors</a>
        </div>
        </div>
    </div>
    </div>
    @endsection
