@extends('layouts.app')

@section('title','New Performance')

@section('content')
    <div class="card p-4 bg-white text-dark">
    <h4>Schedule Performance</h4>
    <form action="{{ route('performances.store') }}" method="POST">
        @csrf

        <div class="mb-3">
        <label class="form-label">Play</label>
        <select name="play_id" class="form-select" required>
            <option value="">Select play</option>
            @foreach($plays as $p)
            <option value="{{ $p->id }}">{{ $p->title }}</option>
            @endforeach
        </select>
        </div>

        <div class="mb-3">
        <label class="form-label">Starts At</label>
        <input type="datetime-local" name="starts_at" class="form-control" required>
        </div>

        <div class="mb-3">
        <label class="form-label">Venue</label>
        <input type="text" name="venue" class="form-control">
        </div>

        <div class="mb-3">
        <label class="form-label">Available Seats</label>
        <input type="number" name="available_seats" class="form-control" value="100">
        </div>

        <div class="mb-3">
        <label class="form-label">Ticket Price</label>
        <input type="number" step="0.01" name="ticket_price" class="form-control" value="50.00">
        </div>

        <hr>
        <h6>Cast (choose actors and optional role name)</h6>

        <div id="cast-list">
        @foreach($actors->take(4) as $actor)
            <div class="d-flex gap-2 mb-2 align-items-center">
            <input type="checkbox" name="actors[]" value="{{ $actor->id }}" id="actor-{{ $actor->id }}">
            <label class="mb-0 me-2" for="actor-{{ $actor->id }}">{{ $actor->first_name }} {{ $actor->last_name }}</label>
            <input type="text" name="role_names[]" placeholder="Role name (optional)" class="form-control">
            </div>
        @endforeach
        </div>

        <button class="btn btn-primary mt-3">Save Performance</button>
    </form>
    </div>
    @endsection
