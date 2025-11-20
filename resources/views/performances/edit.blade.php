@extends('layouts.app')

@section('title', 'Edit Performance')

@section('content')
<div class="container">
    <div class="card shadow-lg bg-white p-4">
        <h2 class="display-5 fw-light text-dark mb-4">Edit Performance</h2>

        <form action="{{ route('performances.update', $performance) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Play</label>
                <select name="play_id" class="form-control" required>
                    <option value="">Select a play</option>
                    @foreach($plays as $play)
                        <option value="{{ $play->id }}" {{ old('play_id', $performance->play_id) == $play->id ? 'selected' : '' }}>
                            {{ $play->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date & Time</label>
                <input type="datetime-local" name="starts_at" class="form-control"
                    value="{{ old('starts_at', $performance->starts_at->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Venue</label>
                <input type="text" name="venue" class="form-control"
                    value="{{ old('venue', $performance->venue) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Available Seats</label>
                <input type="number" name="available_seats" class="form-control"
                    value="{{ old('available_seats', $performance->available_seats) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ticket Price</label>
                <input type="number" step="0.01" name="ticket_price" class="form-control"
                    value="{{ old('ticket_price', $performance->ticket_price) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Cast (Actors & Roles)</label>
                <div id="cast-container">
                    @foreach($performance->actors as $index => $actor)
                    <div class="row mb-2 cast-row">
                        <div class="col-md-5">
                            <select name="actors[]" class="form-control">
                                <option value="">Select Actor</option>
                                @foreach($actors as $a)
                                    <option value="{{ $a->id }}" {{ $actor->id == $a->id ? 'selected' : '' }}>
                                        {{ $a->first_name }} {{ $a->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="role_names[]" class="form-control"
                                    placeholder="Role name" value="{{ $actor->pivot->role_name }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-center">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-cast w-100">
                                <i class="fas fa-trash-alt me-1"></i> Remove
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-secondary btn-sm mt-2" id="add-cast">
                    <i class="fas fa-user-plus me-1"></i> Add Actor
                </button>
            </div>

            <div class="mt-4 pt-2 border-top">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update Performance
                </button>
                <a href="{{ route('performances.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times-circle me-1"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const castContainer = document.getElementById('cast-container');
    const addCastBtn = document.getElementById('add-cast');

    
    const newRowTemplate = `
        <div class="row mb-2 cast-row">
            <div class="col-md-5">
                <select name="actors[]" class="form-control">
                    <option value="">Select Actor</option>
                    @foreach($actors as $a)
                        <option value="{{ $a->id }}">{{ $a->first_name }} {{ $a->last_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <input type="text" name="role_names[]" class="form-control" placeholder="Role name">
            </div>
            <div class="col-md-2 d-flex align-items-center">
                <button type="button" class="btn btn-outline-danger btn-sm remove-cast w-100">
                    <i class="fas fa-trash-alt me-1"></i> Remove
                </button>
            </div>
        </div>
    `;

    addCastBtn.addEventListener('click', function() {

        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = newRowTemplate.trim();
        castContainer.appendChild(tempDiv.firstChild);
    });

    castContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-cast') || e.target.closest('.remove-cast')) {


            if (confirm('Are you sure you want to remove this cast member?')) {
                const button = e.target.classList.contains('remove-cast') ? e.target : e.target.closest('.remove-cast');
                button.closest('.cast-row').remove();
            }
        }
    });
});
</script>
@endsection
